<?php
// Controllers/Admin/OfferController.php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\Offer;
use Models\Store;

class OfferController extends Controller {
    private $offerModel;
    private $storeModel;
    
    public function __construct() {
        $this->requireAdmin();
        $this->offerModel = new Offer();
        $this->storeModel = new Store();
    }

    public function create() {
        if (isPost()) {
            $data = [
                'store_id' => post('store_id'),
                'title' => post('title'),
                'description' => post('description'),
                'offer_type' => post('offer_type', 'deal'),
                'coupon_code' => post('coupon_code'),
                'discount_text' => post('discount_text'),
                'cashback_amount' => post('cashback_amount', 0),
                'cashback_percentage' => post('cashback_percentage', 0),
                'terms_conditions' => post('terms_conditions'),
                'start_date' => post('start_date'),
                'end_date' => post('end_date'),
                'is_featured' => post('is_featured', 0),
                'is_exclusive' => post('is_exclusive', 0),
                'status' => post('status', 'active')
            ];

            // Handle offer image upload
            if (isset($_FILES['offer_image']) && $_FILES['offer_image']['error'] === UPLOAD_ERR_OK) {
                $offerImage = $this->uploadFile($_FILES['offer_image'], 'offers');
                if ($offerImage) {
                    $data['offer_image'] = $offerImage;
                }
            }

            $offerId = $this->offerModel->create($data);

            if ($offerId) {
                $this->setFlash('success', 'Offer created successfully');
                $this->redirect('/admin/offers');
            } else {
                $this->setFlash('error', 'Failed to create offer');
            }
        }

        $stores = $this->storeModel->getAllActiveStores();
        
        $data = [
            'title' => 'Create Offer - Admin',
            'stores' => $stores,
            'user' => $this->getUser()
        ];

        $this->view('admin/offers/create', $data);
    }

    public function edit($id) {
        $offer = $this->offerModel->find($id);

        if (!$offer) {
            $this->setFlash('error', 'Offer not found');
            $this->redirect('/admin/offers');
        }

        if (isPost()) {
            $data = [
                'store_id' => post('store_id'),
                'title' => post('title'),
                'description' => post('description'),
                'offer_type' => post('offer_type', 'deal'),
                'coupon_code' => post('coupon_code'),
                'discount_text' => post('discount_text'),
                'cashback_amount' => post('cashback_amount', 0),
                'cashback_percentage' => post('cashback_percentage', 0),
                'terms_conditions' => post('terms_conditions'),
                'start_date' => post('start_date'),
                'end_date' => post('end_date'),
                'is_featured' => post('is_featured', 0),
                'is_exclusive' => post('is_exclusive', 0),
                'status' => post('status', 'active')
            ];

            // Handle offer image upload
            if (isset($_FILES['offer_image']) && $_FILES['offer_image']['error'] === UPLOAD_ERR_OK) {
                $offerImage = $this->uploadFile($_FILES['offer_image'], 'offers');
                if ($offerImage) {
                    // Delete old image if exists
                    if (!empty($offer['offer_image'])) {
                        $oldImagePath = __DIR__ . '/../../public/uploads/offers/' . $offer['offer_image'];
                        if (file_exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }
                    $data['offer_image'] = $offerImage;
                }
            }

            if ($this->offerModel->update($id, $data)) {
                $this->setFlash('success', 'Offer updated successfully');
                $this->redirect('/admin/offers');
            } else {
                $this->setFlash('error', 'Failed to update offer');
            }
        }

        $stores = $this->storeModel->getAllActiveStores();
        
        $data = [
            'title' => 'Edit Offer - Admin',
            'offer' => $offer,
            'stores' => $stores,
            'user' => $this->getUser()
        ];

        $this->view('admin/offers/edit', $data);
    }

    public function delete($id) {
        $offer = $this->offerModel->find($id);
        
        // Delete offer image if exists
        if ($offer && !empty($offer['offer_image'])) {
            $imagePath = __DIR__ . '/../../public/uploads/offers/' . $offer['offer_image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        if ($this->offerModel->delete($id)) {
            $this->setFlash('success', 'Offer deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete offer');
        }

        $this->redirect('/admin/offers');
    }
}
?>