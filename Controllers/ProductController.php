<?php
// Controllers/ProductController.php

namespace Controllers;

use Controllers\Controller;
use Models\Product;
use Models\Store;
use Models\Category;

class ProductController extends Controller {
    private $productModel;
    private $storeModel;
    private $categoryModel;
    
    public function __construct() {
        $this->productModel = new Product();
        $this->storeModel = new Store();
        $this->categoryModel = new Category();
    }

    // Show all products with optional category filter
    public function index() {
        $categorySlug = get('category');
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 24;
        $offset = ($page - 1) * $perPage;
        
        // Get all categories for sidebar
        $categories = $this->categoryModel->all();
        
        // Add product count for each category
        foreach ($categories as &$category) {
            $category['product_count'] = $this->productModel->countProducts($category['id']);
        }
        
        $selectedCategory = null;
        
        if ($categorySlug) {
            // Get products by category
            $selectedCategory = $this->categoryModel->first('slug', $categorySlug);
            if ($selectedCategory) {
                $products = $this->productModel->getProductsByCategory($selectedCategory['id'], $perPage, $offset);
                $totalProducts = $this->productModel->countProducts($selectedCategory['id']);
            } else {
                $products = [];
                $totalProducts = 0;
            }
        } else {
            // Get all products
            $products = $this->productModel->getAllActiveProducts($perPage, $offset);
            $totalProducts = $this->productModel->countProducts();
        }
        
        $totalPages = ceil($totalProducts / $perPage);
        
        // Get product stores for each product
        foreach ($products as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }
        
        $data = [
            'title' => $selectedCategory ? $selectedCategory['name'] . ' Products' : 'All Products',
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Products', 'url' => '/products'],
                ['name' => $selectedCategory ? $selectedCategory['name'] : 'All Categories', 'url' => '']
            ]
        ];
        
        $this->view('products/index', $data);
    }

    // Show products by category (alternative URL structure)
    public function category($slug) {
        $category = $this->categoryModel->first('slug', $slug);
        
        if (!$category) {
            $this->redirect('/products');
            return;
        }
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 24;
        $offset = ($page - 1) * $perPage;
        
        // Get all categories for sidebar
        $categories = $this->categoryModel->all();
        
        // Add product count for each category
        foreach ($categories as &$cat) {
            $cat['product_count'] = $this->productModel->countProducts($cat['id']);
        }
        
        $products = $this->productModel->getProductsByCategory($category['id'], $perPage, $offset);
        $totalProducts = $this->productModel->countProducts($category['id']);
        $totalPages = ceil($totalProducts / $perPage);
        
        // Get product stores for each product
        foreach ($products as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }
        
        $data = [
            'title' => $category['name'] . ' - Products & Deals',
            'category' => $category,
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $category,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Products', 'url' => '/products'],
                ['name' => $category['name'], 'url' => '']
            ]
        ];
        
        $this->view('products/index', $data);
    }

    // Show products by store
    public function store($slug) {
        $store = $this->storeModel->first('slug', $slug);
        
        if (!$store) {
            $this->redirect('/stores');
            return;
        }
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 24;
        $offset = ($page - 1) * $perPage;
        
        $products = $this->productModel->getProductsByStore($store['id'], $perPage, $offset);
        $totalProducts = $this->productModel->countProducts(null, $store['id']);
        $totalPages = ceil($totalProducts / $perPage);
        
        // Get all stores for each product
        foreach ($products as &$product) {
            $product['all_stores'] = $this->productModel->getProductStores($product['id']);
        }
        
        $data = [
            'title' => $store['name'] . ' Products - Best Deals',
            'store' => $store,
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Stores', 'url' => '/stores'],
                ['name' => $store['name'], 'url' => '']
            ]
        ];
        
        $this->view('products/store', $data);
    }

    // Show single product detail
    public function detail($slug) {
        $product = $this->productModel->getProductBySlug($slug);
        
        if (!$product) {
            $this->redirect('/products');
            return;
        }
        
        // Increment click count
        $this->productModel->incrementClickCount($product['id']);
        
        // Get product data
        $productImages = $this->productModel->getProductImages($product['id']);
        $productStores = $this->productModel->getProductStores($product['id']);
        $productCategories = $this->productModel->getProductCategories($product['id']);
        $similarProducts = $this->productModel->getSimilarProducts($product['id'], 6);
        
        // Get similar products stores
        foreach ($similarProducts as &$similar) {
            $similar['stores'] = $this->productModel->getProductStores($similar['id']);
        }
        
        $data = [
            'title' => $product['name'] . ' - Best Price & Cashback',
            'product' => $product,
            'productImages' => $productImages,
            'productStores' => $productStores,
            'productCategories' => $productCategories,
            'similarProducts' => $similarProducts,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Products', 'url' => '/products'],
                ['name' => $product['name'], 'url' => '']
            ]
        ];
        
        $this->view('products/detail', $data);
    }

    // Search products
    public function search() {
        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
        
        if (empty($keyword)) {
            $this->redirect('/products');
            return;
        }
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 24;
        $offset = ($page - 1) * $perPage;
        
        $products = $this->productModel->searchProducts($keyword, $perPage, $offset);
        
        // Get product stores for each product
        foreach ($products as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }
        
        $data = [
            'title' => 'Search Results for "' . htmlspecialchars($keyword) . '"',
            'keyword' => $keyword,
            'products' => $products,
            'currentPage' => $page,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Search', 'url' => '']
            ]
        ];
        
        $this->view('products/search', $data);
    }

    // Featured products
    public function featured() {
        $products = $this->productModel->getFeaturedProducts(24);
        
        // Get product stores for each product
        foreach ($products as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }
        
        $data = [
            'title' => 'Featured Products - Best Deals',
            'products' => $products,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Featured Products', 'url' => '']
            ]
        ];
        
        $this->view('products/featured', $data);
    }

    // Trending products
    public function trending() {
        $products = $this->productModel->getTrendingProducts(24);
        
        // Get product stores for each product
        foreach ($products as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }
        
        $data = [
            'title' => 'Trending Products - Popular Deals',
            'products' => $products,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Trending Products', 'url' => '']
            ]
        ];
        
        $this->view('products/trending', $data);
    }

    // Bestseller products
    public function bestsellers() {
        $products = $this->productModel->getBestsellerProducts(24);
        
        // Get product stores for each product
        foreach ($products as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }
        
        $data = [
            'title' => 'Bestseller Products - Top Rated',
            'products' => $products,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Bestsellers', 'url' => '']
            ]
        ];
        
        $this->view('products/bestsellers', $data);
    }
}
?>