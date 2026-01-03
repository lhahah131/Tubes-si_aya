<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

class CatalogController extends Controller
{
    private function getProducts() {
        if (!Storage::exists('products.json')) {
            return [];
        }
        $json = Storage::get('products.json');
        return json_decode($json, true) ?? [];
    }

    private function getReviews() {
        if (!Storage::exists('reviews.json')) {
            return [];
        }
        $json = Storage::get('reviews.json');
        return json_decode($json, true) ?? [];
    }

    public function index(Request $request)
    {
        $products = $this->getProducts();
        $reviews = $this->getReviews();

        // SEARCH
        if ($request->has('search')) {
            $search = strtolower($request->search);
            $products = array_filter($products, function ($p) use ($search) {
                return str_contains(strtolower($p['name']), $search);
            });
        }

        // CATEGORY FILTER
        if ($request->has('category') && $request->category != 'All') {
            $category = $request->category;
            $products = array_filter($products, function ($p) use ($category) {
                return $p['category'] == $category;
            });
        }

        return view('catalog', compact('products', 'reviews'));
    }

    public function addToCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        $products = $this->getProducts();

        // Ensure ID is integer for consistency
        $id = (int)$id;

        $productFound = false;

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
            $productFound = true;
        } else {
            foreach ($products as $p) {
                // Strict type comparison after casting $id to int
                if ((int)$p['id'] === $id) {
                    $cart[$id] = $p;
                    $cart[$id]['qty'] = 1;
                    $productFound = true;
                    break; // Stop loop once found
                }
            }
        }

        if ($productFound) {
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
        }

        return redirect()->back()->with('error', 'Gagal menambahkan: Produk tidak valid atau telah dihapus.');
    }

    public function buyNow(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        $products = $this->getProducts();
        
        $id = (int)$id; // Ensure consistent int casting
        $productFound = false;

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
            $productFound = true;
        } else {
            foreach ($products as $p) {
                if ((int)$p['id'] === $id) {
                    $cart[$id] = $p;
                    $cart[$id]['qty'] = 1;
                    $productFound = true;
                    break;
                }
            }
        }
        
        if ($productFound) {
            session()->put('cart', $cart);
            return redirect('/checkout');
        }

        return redirect()->back()->with('error', 'Produk tidak valid.');
    }

    public function removeFromCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }

    public function checkout()
    {
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu untuk melanjutkan pesanan.');
        }
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('catalog.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        
        return view('checkout', compact('cart', 'total'));
    }

    public function updateCart(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|numeric|min:1'
        ]);

        $cart = session()->get('cart', []);

        // Ensure ID is integer
        $id = (int)$id;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = (int)$request->qty;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Jumlah produk diperbarui!');
        }

        return redirect()->back()->with('error', 'Produk tidak ditemukan di keranjang.');
    }

    public function processCheckout(Request $request)
    {
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Sesi anda berakhir, silahkan login kembali.');
        }

        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'address' => 'required|string|min:10|max:500',
            'phone' => 'required|string|min:10|max:15',
        ], [
            'name.required' => 'Nama lengkap harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'address.required' => 'Alamat pengiriman harus diisi',
            'address.min' => 'Alamat minimal 10 karakter',
            'phone.required' => 'Nomor telepon harus diisi',
        ]);

        // Get cart from session
        $fullCart = session()->get('cart', []);
        
        // Filter by selected items
        $selectedIdsStr = $request->input('selected_items_str');
        $selectedCart = [];
        
        if ($selectedIdsStr) {
            $selectedIds = explode(',', $selectedIdsStr);
            foreach ($selectedIds as $id) {
                if (isset($fullCart[$id])) {
                    $selectedCart[$id] = $fullCart[$id];
                }
            }
        } else {
            // Fallback: use full cart if logic fails, or better, validation error
            // For now, let's assume if it makes it here without JS, we take all? No, let's be strict.
             $selectedCart = $fullCart; // Default to full cart if no specific selection sent (backward compat)
        }

        if (empty($selectedCart)) {
            return redirect('/checkout')->with('error', 'Keranjang kosong atau tidak ada produk dipilih!');
        }

        // Calculate total
        $total = 0;
        foreach ($selectedCart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        $subtotal = $total;
        $shipping = 15000;
        $total += $shipping;

        // Create order data
        $order = [
            'id' => 'ORD-' . date('YmdHis') . '-' . rand(1000, 9999),
            'name' => $validated['name'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'items' => $selectedCart,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'payment_method' => null, // Set null initially, selected on next page
            'status' => 'pending',
            'created_at' => now()
        ];

        // Save to session
        session()->put('current_order', $order);
        
        // Remove only PURCHASED items from cart, leave the rest? 
        // Typically cart is cleared, but if we have partial checkout, we should only remove selected.
        if ($selectedIdsStr) {
            foreach ($selectedIds as $id) {
                unset($fullCart[$id]);
            }
            session()->put('cart', $fullCart);
        } else {
             session()->forget('cart');
        }

        // Redirect to payment page with success message
        return redirect('/payment')->with([
            'success' => 'Data pembayaran tersimpan! Silahkan pilih metode pembayaran',
            'order' => $order
        ]);
    }

    public function info()
    {
        return view('info');
    }

    public function payment()
    {
        return view('payment');
    }

    public function processPayment(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,cod,transfer',
            'bank_name' => 'required_if:payment_method,transfer|nullable|string',
            'account_number' => 'required_if:payment_method,transfer|nullable|numeric',
            'account_holder' => 'required_if:payment_method,transfer|nullable|string',
        ], [
            'payment_method.required' => 'Pilih metode pembayaran',
            'bank_name.required_if' => 'Nama Bank/E-Wallet wajib diisi untuk transfer',
            'account_number.required_if' => 'Nomor rekening wajib diisi untuk transfer',
            'account_holder.required_if' => 'Nama pemilik rekening wajib diisi untuk transfer',
        ]);

        $order = session()->get('current_order');
        if (!$order) {
            return redirect('/checkout')->with('error', 'Tidak ada pesanan aktif. Silahkan checkout terlebih dahulu.');
        }

        // Update order with chosen payment method and change status
        $order['payment_method'] = $validated['payment_method'];
        $order['status'] = 'Pending'; // Set to pending initially
        $order['date'] = date('d M Y'); // Add readable date for admin
        
        // Save to persistent storage (JSON)
        $orders = [];
        if (Storage::exists('orders.json')) {
            $json = Storage::get('orders.json');
            $orders = json_decode($json, true) ?? [];
        }
        // Check for duplicate ID and prevent double entry
        $exists = false;
        foreach ($orders as $key => $existingOrder) {
            if ($existingOrder['id'] === $order['id']) {
                $orders[$key] = $order; // Update existing
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $orders[] = $order;
        }

        Storage::put('orders.json', json_encode($orders, JSON_PRETTY_PRINT));

        session()->put('current_order', $order);

        // In a real integration, here we'd initiate gateway request and redirect to gateway / payment page.
        // For now, redirect to info/success page or back indicating completion
        return redirect()->route('catalog.index')->with('success', 'Pesanan berhasil dibuat! Admin akan segera memprosesnya.');
    }

    // JAVA SCRIPT AJAX API HANDLERS
    public function getProductsApi(Request $request)
    {
        $products = $this->getProducts();

        // SEARCH
        if ($request->has('search') && $request->search != '') {
            $search = strtolower($request->search);
            $products = array_filter($products, function ($p) use ($search) {
                return str_contains(strtolower($p['name']), $search);
            });
        }

        // CATEGORY FILTER
        if ($request->has('category') && $request->category != 'All' && $request->category != '') {
            $category = $request->category;
            $products = array_filter($products, function ($p) use ($category) {
                return $p['category'] == $category;
            });
        }

        return response()->json(array_values($products));
    }

    public function addToCartApi(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        $products = $this->getProducts();
        $id = (int)$id;

        $product = null;
        foreach ($products as $p) {
            if ((int)$p['id'] === $id) {
                $product = $p;
                break;
            }
        }

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }

        $qty = $request->input('quantity', 1);
        $qty = max(1, intval($qty)); // Ensure at least 1

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = $product;
            $cart[$id]['qty'] = $qty;
        }

        session()->put('cart', $cart);
        
        return response()->json([
            'success' => true, 
            'message' => 'Berhasil Masuk Keranjang! 🛒',
            'cart_count' => count($cart),
            'product_name' => $product['name']
        ]);
    }

    public function getCartApi()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        
        return response()->json([
            'cart' => $cart,
            'total' => $total,
            'count' => count($cart)
        ]);
    }

    public function processCheckoutApi(Request $request)
    {
        if (!session()->has('user')) {
            return response()->json(['success' => false, 'message' => 'Anda harus login terlebih dahulu']);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'address' => 'required|string|min:10|max:500',
            'phone' => 'required|string|min:10|max:15',
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return response()->json(['success' => false, 'message' => 'Keranjang kosong!']);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        $subtotal = $total;
        $shipping = 15000;
        $total += $shipping;

        $order = [
            'id' => 'ORD-' . date('YmdHis') . '-' . rand(1000, 9999),
            'name' => $validated['name'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'items' => $cart,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'payment_method' => 'pending',
            'status' => 'Pending',
            'date' => date('d M Y'),
            'created_at' => now()
        ];

        $orders = [];
        if (Storage::exists('orders.json')) {
            $json = Storage::get('orders.json');
            $orders = json_decode($json, true) ?? [];
        }
        $orders[] = $order;
        Storage::put('orders.json', json_encode($orders, JSON_PRETTY_PRINT));

        session()->forget('cart');

        return response()->json([
            'success' => true, 
            'message' => 'Pesanan berhasil dibuat!',
            'order_id' => $order['id']
        ]);
    }
    public function getReviewsApi()
    {
        return response()->json($this->getReviews());
    }

    public function submitReviewApi(Request $request)
    {
        if (!session()->has('user')) {
            return response()->json(['success' => false, 'message' => 'Anda harus login untuk memberikan ulasan']);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:500',
        ]);

        $user = session()->get('user');
        $reviews = $this->getReviews();

        $newReview = [
            'id' => uniqid(),
            'name' => $user['name'] ?? 'Pelanggan',
            'rating' => (int)$validated['rating'],
            'comment' => $validated['comment'],
            'date' => date('d M Y'),
            'avatar' => rand(0, 1) ? '👩' : '👨'
        ];

        array_unshift($reviews, $newReview); // Newest first
        Storage::put('reviews.json', json_encode($reviews, JSON_PRETTY_PRINT));

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas ulasan Anda! ✨',
            'review' => $newReview
        ]);
    }

    public function myOrders()
    {
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu.');
        }

        $user = session()->get('user');
        $orders = [];
        if (Storage::exists('orders.json')) {
            $json = Storage::get('orders.json');
            $allOrders = json_decode($json, true) ?? [];
            
            // Filter orders for current user (matching by name for now as we don't have user IDs in orders strictly linked yet or simple auth)
            // Ideally we should use User ID.
            $orders = array_filter($allOrders, function($order) use ($user) {
                // Loose matching to ensure user finds their orders. 
                // In production, use User ID.
                return isset($order['name']) && $order['name'] === $user['name']; 
            });
        }
        
        // Sort by date new to old
        usort($orders, function($a, $b) {
            return strtotime($b['created_at'] ?? 'now') - strtotime($a['created_at'] ?? 'now');
        });

        return view('my_orders', compact('orders'));
    }
}
