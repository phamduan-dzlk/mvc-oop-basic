<?php
class AdminController extends HomeController
{
    public $product;
    public function __construct()
    {
        $this->product = new Watch();
        checkAdmin(); // Chỉ admin mới chạy được các hàm bên dưới
    }
    public function home()
    {
        $products = $this->product->getAll();
        require_once PATH_ROOT . '/views/admin/index.php';
    }

    public function create()
    {
        // show form hoặc xử lý POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->product->create([
                'name' => $_POST['name'] ?? '',
                'category_id' => $_POST['category_id'] ?? 0,
                'price' => $_POST['price'] ?? 0,
                'description' => $_POST['description'] ?? '',
                'image' => $_POST['image'] ?? ''
            ]);
            $this->redirect('?act=admin');
        }

        require_once PATH_ROOT . '/views/admin/create.php';
    }

    public function detail($id)
    {
        $product = $this->product->find($id);
        if (!$product) {
            $this->redirect('?act=admin');
        }
        require_once PATH_ROOT . '/views/admin/detail.php';
    }

    public function edit($id)
    {
        $product = $this->product->find($id);
        if (!$product) {
            $this->redirect('?act=admin');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->product->update($id, [
                'name' => $_POST['name'] ?? '',
                'category_id' => $_POST['category_id'] ?? 0,
                'price' => $_POST['price'] ?? 0,
                'description' => $_POST['description'] ?? '',
                'image' => $_POST['image'] ?? ''
            ]);
            $this->redirect('?act=admin');
        }

        require_once PATH_ROOT . '/views/admin/edit.php';
    }

    public function delete($id)
    {
        $this->product->delete($id);
        $this->redirect('?act=admin');
    }
}
