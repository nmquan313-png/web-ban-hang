<?php
class CategoryController extends DefaultController {
    
    public function products($categoryId) {
        $category = $this->categoryModel->getById($categoryId);
        
        if (!$category) {
            header("Location: /");
            exit();
        }

        // Lấy sản phẩm theo category
        $query = "SELECT p.*, c.name as category_name 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.category_id = :category_id AND p.status = 1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        $products = $stmt->fetchAll();

        include 'app/views/product/list.php';
    }
}
?>