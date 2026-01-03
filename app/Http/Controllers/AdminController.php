<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{


    private $jsonPath = 'products.json';

    public function dashboard() {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Silahkan login sebagai admin.');
        }

        $products = $this->getProducts();
        $orders = $this->getOrders();
        $users = $this->getUsers();

        $totalProducts = count($products);
        $totalOrders = count($orders);
        $totalUsers = count($users);
        
        // Simulating revenue calculation from orders
        $totalRevenue = array_sum(array_column($orders, 'total'));

        // Calculate Weekly Chart Data
        $chartData = [];
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $today = date('D');
        
        // Initialize last 7 days with 0
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayName = date('D', strtotime($date));
            $chartData[$date] = [
                'day' => $dayName,
                'total' => 0,
                'label' => date('d/m', strtotime($date))
            ];
        }

        // Aggregate orders
        foreach ($orders as $order) {
            // Assuming order has created_at timestamp
            $orderDate = date('Y-m-d', strtotime($order['created_at'] ?? 'now'));
            if (isset($chartData[$orderDate])) {
                $chartData[$orderDate]['total'] += $order['total'];
            }
        }

        // Get 3 recent orders for dashboard
        $recentOrders = array_slice(array_reverse($orders), 0, 3); // Reverse to get latest first

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalUsers', 'totalRevenue', 'recentOrders', 'chartData'));
    }

    public function products() {
        $products = $this->getProducts();
        return view('admin.products.index', compact('products'));
    }

    public function storeProduct(Request $request) {
        $products = $this->getProducts();
        
        $imagePath = 'https://via.placeholder.com/150'; // Default
        if ($request->hasFile('img')) {
            $path = $request->file('img')->store('products', 'public');
            $imagePath = '/storage/' . $path;
        }

        $maxId = 0;
        foreach ($products as $product) {
            if (isset($product['id']) && $product['id'] > $maxId) {
                $maxId = (int)$product['id'];
            }
        }
        $newId = $maxId + 1;

        $newProduct = [
            'id' => $newId,
            'name' => $request->name,
            'category' => $request->category,
            'price' => (int)$request->price,
            'stock' => (int)$request->stock,
            'status' => $request->status ?? 'active',
            'img' => $imagePath,
        ];

        $products[] = $newProduct;
        $this->saveProducts($products);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function updateProduct(Request $request, $id) {
        $products = $this->getProducts();
        
        foreach ($products as &$p) {
            if ($p['id'] == $id) {
                $p['name'] = $request->name;
                $p['category'] = $request->category;
                $p['price'] = (int)$request->price;
                $p['stock'] = (int)$request->stock;
                $p['status'] = $request->status;
                
                if ($request->hasFile('img')) {
                    $path = $request->file('img')->store('products', 'public');
                    $p['img'] = '/storage/' . $path;
                }
                break;
            }
        }

        $this->saveProducts($products);
        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function deleteProduct($id) {
        $products = $this->getProducts();
        
        $products = array_filter($products, function($p) use ($id) {
            return $p['id'] != $id;
        });

        $this->saveProducts(array_values($products)); // Reindex array
        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus!');
    }

    private function getProducts() {
        if (!Storage::exists($this->jsonPath)) {
            return [];
        }
        $json = Storage::get($this->jsonPath);
        return json_decode($json, true) ?? [];
    }

    private function saveProducts($products) {
        Storage::put($this->jsonPath, json_encode($products, JSON_PRETTY_PRINT));
    }

    private $ordersPath = 'orders.json';
    private $usersPath = 'users.json';

    public function orders() {
        $orders = $this->getOrders();
        return view('admin.orders.index', compact('orders'));
    }

    public function users() {
        $users = $this->getUsers();
        return view('admin.users.index', compact('users'));
    }

    public function showOrder($id) {
        $orders = $this->getOrders();
        $order = null;
        foreach ($orders as $o) {
            if ((string)$o['id'] === (string)$id) {
                $order = $o;
                break;
            }
        }
        
        if (!$order) {
            return redirect()->route('admin.orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('admin.orders.show', compact('order'));
    }

    public function confirmOrder(Request $request, $id) {
        $orders = $this->getOrders();
        $updated = false;
        $newStatus = $request->input('status');
        $orderIndex = -1;

        // Find order
        foreach ($orders as $key => $order) {
            if ((string)$order['id'] === (string)$id) {
                $orderIndex = $key;
                break;
            }
        }

        if ($orderIndex !== -1) {
            // Update Status
            $orders[$orderIndex]['status'] = $newStatus;
            
            // If status is 'Selesai', set timestamp for auto-deletion in 24h
            if ($newStatus == 'Selesai') {
                $orders[$orderIndex]['completed_at'] = date('Y-m-d H:i:s');
                $notificationMsg = "Pesanan diselesaikan. Data akan otomatis dihapus dalam 24 jam.";
            } else {
                // If status changed back from Selesai to something else, remove completed_at
                if (isset($orders[$orderIndex]['completed_at'])) {
                    unset($orders[$orderIndex]['completed_at']);
                }
                $notificationMsg = "Status diperbarui menjadi $newStatus. Notifikasi telah dikirim ke user.";
            }

            $this->saveOrders($orders);
            return redirect()->route('admin.orders')->with('success', $notificationMsg);
        }

        return redirect()->route('admin.orders')->with('error', 'Pesanan tidak ditemukan.');
    }

    private function getOrders() {
        if (!Storage::exists($this->ordersPath)) {
            return [];
        }
        $json = Storage::get($this->ordersPath);
        $orders = json_decode($json, true) ?? [];
        
        // Auto-cleanup orders completed > 24 hours ago
        $cleanedOrders = [];
        $hasChanges = false;
        $now = time();

        foreach ($orders as $order) {
            $shouldKeep = true;
            if (isset($order['status']) && $order['status'] == 'Selesai' && isset($order['completed_at'])) {
                $completedTime = strtotime($order['completed_at']);
                // 24 hours = 86400 seconds
                if (($now - $completedTime) > 86400) {
                    $shouldKeep = false;
                    $hasChanges = true;
                }
            }
            
            if ($shouldKeep) {
                $cleanedOrders[] = $order;
            }
        }

        if ($hasChanges) {
            $this->saveOrders($cleanedOrders);
            return $cleanedOrders;
        }

        return $orders;
    }

    private function saveOrders($orders) {
        Storage::put($this->ordersPath, json_encode($orders, JSON_PRETTY_PRINT));
    }

    private function getUsers() {
        if (!Storage::exists($this->usersPath)) {
            return [];
        }
        $json = Storage::get($this->usersPath);
        return json_decode($json, true) ?? [];
    }
    public function deleteUser($id) {
        $users = $this->getUsers();
        
        $users = array_filter($users, function($u) use ($id) {
            // Strict comparison might fail if id types differ (string vs int), use loose or ensure casting
            return (string)($u['id'] ?? '') !== (string)$id;
        });

        $this->saveUsers(array_values($users)); // Reindex array
        return redirect()->back()->with('success', 'User berhasil dihapus!');
    }
}
