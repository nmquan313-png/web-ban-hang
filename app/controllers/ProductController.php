<?php
class ProductController extends DefaultController {
    
    public function show($id) {
        $product = $this->productModel->getById($id);
        
        if (!$product) {
            header("Location: /");
            exit();
        }
        
        include 'app/views/product/show.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'sale_price' => $_POST['sale_price'] ?? 0,
                'category_id' => $_POST['category_id'],
                'quantity' => $_POST['quantity'],
                'status' => $_POST['status'] ?? 1,
                'image' => $this->uploadImage()
            ];

            if ($this->productModel->create($data)) {
                header("Location: /admin/products");
                exit();
            }
        }

        $categories = $this->categoryModel->getAll();
        include 'app/views/product/add.php';
    }

    public function edit($id) {
        $product = $this->productModel->getById($id);
        
        if (!$product) {
            header("Location: /admin/products");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'sale_price' => $_POST['sale_price'] ?? 0,
                'category_id' => $_POST['category_id'],
                'quantity' => $_POST['quantity'],
                'status' => $_POST['status'] ?? 1,
                'image' => !empty($_FILES['image']['name']) ? $this->uploadImage() : $product['image']
            ];

            if ($this->productModel->update($id, $data)) {
                header("Location: /admin/products");
                exit();
            }
        }

        $categories = $this->categoryModel->getAll();
        include 'app/views/product/edit.php';
    }

    public function delete($id) {
        if ($this->productModel->delete($id)) {
            header("Location: /admin/products");
            exit();
        }
    }

    private function uploadImage() {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $targetDir = "public/uploads/";
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            
            $fileName = time() . "_" . basename($_FILES["image"]["name"]);
            $targetFile = $targetDir . $fileName;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                return $fileName;
            }
        }
        return '';
    }

    public function search() {
        $keyword = $_GET['q'] ?? '';
        $products = $this->productModel->search($keyword);
        include 'app/views/product/list.php';
    }
}
?>