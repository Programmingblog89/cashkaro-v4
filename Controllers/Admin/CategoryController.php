<?php
// Controllers/Admin/CategoryController.php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\Category;

class CategoryController extends Controller {
    private $categoryModel;
    
    public function __construct() {
        $this->requireAdmin();
        $this->categoryModel = new Category();
    }

    public function create() {
        if (isPost()) {
            $data = [
                'name' => post('name'),
                'slug' => generateSlug(post('name')),
                'description' => post('description'),
                'icon' => post('icon'),
                'parent_id' => post('parent_id'),
                'display_order' => post('display_order', 0),
                'status' => post('status', 'active')
            ];

            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $image = $this->uploadFile($_FILES['image'], 'categories');
                if ($image) {
                    $data['image'] = $image;
                }
            }

            $categoryId = $this->categoryModel->create($data);

            if ($categoryId) {
                $this->setFlash('success', 'Category created successfully');
                $this->redirect('/admin/categories');
            } else {
                $this->setFlash('error', 'Failed to create category');
            }
        }

        $parentCategories = $this->categoryModel->getParentCategories();
        
        $data = [
            'title' => 'Create Category - Admin',
            'parentCategories' => $parentCategories,
            'user' => $this->getUser()
        ];

        $this->view('admin/categories/create', $data);
    }

    public function edit($id) {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            $this->setFlash('error', 'Category not found');
            $this->redirect('/admin/categories');
        }

        if (isPost()) {
            $data = [
                'name' => post('name'),
                'slug' => generateSlug(post('name')),
                'description' => post('description'),
                'icon' => post('icon'),
                'parent_id' => post('parent_id'),
                'display_order' => post('display_order', 0),
                'status' => post('status', 'active')
            ];

            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $image = $this->uploadFile($_FILES['image'], 'categories');
                if ($image) {
                    $data['image'] = $image;
                }
            }

            if ($this->categoryModel->update($id, $data)) {
                $this->setFlash('success', 'Category updated successfully');
                $this->redirect('/admin/categories');
            } else {
                $this->setFlash('error', 'Failed to update category');
            }
        }

        $parentCategories = $this->categoryModel->getParentCategories();
        
        $data = [
            'title' => 'Edit Category - Admin',
            'category' => $category,
            'parentCategories' => $parentCategories,
            'user' => $this->getUser()
        ];

        $this->view('admin/categories/edit', $data);
    }

    public function delete($id) {
        if ($this->categoryModel->delete($id)) {
            $this->setFlash('success', 'Category deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete category');
        }

        $this->redirect('/admin/categories');
    }
}

?>