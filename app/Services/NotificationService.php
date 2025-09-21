<?php
namespace App\Services;


class NotificationService {
    static function CREATED($message = null) {
        notyf()->success($message ?? __('Create Successfully'));
    }

    static function UPDATED($message = null) {
        notyf()->success($message ?? __('Update Successfully'));
    }

    static function DELETED($message = null) {
        notyf()->success($message ?? __('Deleted Successfully'));
    }

    static function ERROR($message = null) {
        notyf()->error($message ?? __('Something went wrong'));
    }

    static function ERROR1($message = null) {
        notyf()->error($message ?? __('You already added a review for this product!'));
    }
    static function REVIEW($message = null) {
        notyf()->success($message ?? __('Review added successfully!'));
    }
    static function STATUS($message = null) {
        notyf()->success($message ?? __('Status has been updated!'));
    }

    static function CART($message = null) {
        notyf()->warning($message ?? __('Please add some products in your cart for view the cart page'));
    }

    static function CART1($message = null) {
        notyf()->success($message ?? __('Added to cart successfully!'));
    }
    static function REMOVE($message = null) {
        notyf()->success($message ?? __('Product removed succesfully!'));
    }
    static function ORDER($message = null) {
        notyf()->success($message ?? __('Updated Order Status!'));
    }
    static function PAYMENT($message = null) {
        notyf()->success($message ?? __('Updated Payment Status Successfully!'));
    }
    static function BANNED($message = null) {
        notyf()->success($message ?? __('account has been banned from website please connect with support!'));
    }
    static function ERROR2($message = null) {
        notyf()->error($message ?? __('This product have orders can\'t delete it.'));
    }
}
