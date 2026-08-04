<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'          => 'nullable|exists:users,id',
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
            'payment_method'   => 'required|string|in:cod,vnpay,bank_transfer',
            'shipping_fee'     => 'nullable|numeric|min:0',
            'discount_amount'  => 'nullable|numeric|min:0',
            'coupon_code'      => 'nullable|string|max:50',
            'status'           => 'nullable|string|in:pending,processing,shipped,delivered,paid,completed,cancelled',
            'items'            => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'is_vat'           => 'nullable|boolean',
            'company_name'     => 'nullable|required_if:is_vat,1|string|max:255',
            'tax_code'         => 'nullable|required_if:is_vat,1|string|max:50',
            'company_email'    => 'nullable|required_if:is_vat,1|email|max:255',
            'company_address'  => 'nullable|required_if:is_vat,1|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required'    => 'Họ tên khách hàng không được để trống.',
            'customer_phone.required'   => 'Số điện thoại không được để trống.',
            'customer_address.required' => 'Địa chỉ giao hàng không được để trống.',
            'payment_method.required'   => 'Vui lòng chọn phương thức thanh toán.',
            'shipping_fee.min'          => 'Phí vận chuyển không được là số âm.',
            'discount_amount.min'       => 'Giảm giá không được là số âm.',
            'items.required'            => 'Đơn hàng phải có ít nhất 1 sản phẩm.',
            'items.min'                 => 'Đơn hàng phải có ít nhất 1 sản phẩm.',
            'items.*.product_id.required' => 'Sản phẩm không hợp lệ.',
            'items.*.product_id.exists'   => 'Sản phẩm chọn không tồn tại.',
            'items.*.quantity.min'        => 'Số lượng phải lớn hơn hoặc bằng 1.',
            'company_name.required_if'  => 'Vui lòng nhập tên công ty khi xuất hóa đơn VAT.',
            'tax_code.required_if'      => 'Vui lòng nhập mã số thuế khi xuất hóa đơn VAT.',
        ];
    }
}
