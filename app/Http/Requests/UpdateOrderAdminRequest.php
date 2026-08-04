<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
            'payment_method'   => 'required|string|in:cod,vnpay,bank_transfer',
            'shipping_fee'     => 'required|numeric|min:0',
            'discount_amount'  => 'required|numeric|min:0',
            'coupon_code'      => 'nullable|string|max:50',
            'is_vat'           => 'nullable|boolean',
            'company_name'     => 'nullable|required_if:is_vat,1|string|max:255',
            'tax_code'         => 'nullable|required_if:is_vat,1|string|max:50',
            'company_email'    => 'nullable|required_if:is_vat,1|email|max:255',
            'company_address'  => 'nullable|required_if:is_vat,1|string|max:500',
            'items'            => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.price'      => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required'    => 'Họ tên khách hàng không được để trống.',
            'customer_phone.required'   => 'Số điện thoại không được để trống.',
            'customer_address.required' => 'Địa chỉ giao hàng không được để trống.',
            'payment_method.required'   => 'Vui lòng chọn phương thức thanh toán.',
            'shipping_fee.required'     => 'Phí vận chuyển không được để trống.',
            'shipping_fee.min'          => 'Phí vận chuyển không được là số âm.',
            'discount_amount.required'  => 'Số tiền giảm giá không được để trống.',
            'discount_amount.min'       => 'Giảm giá không được là số âm.',
            'items.required'            => 'Đơn hàng phải có ít nhất một sản phẩm.',
            'items.min'                 => 'Đơn hàng phải có ít nhất một sản phẩm.',
            'items.*.product_id.required' => 'Vui lòng chọn sản phẩm.',
            'items.*.quantity.min'      => 'Số lượng sản phẩm phải từ 1 trở lên.',
            'items.*.price.min'         => 'Đơn giá sản phẩm không được là số âm.',
            'company_name.required_if'  => 'Vui lòng nhập tên công ty khi xuất hóa đơn VAT.',
            'tax_code.required_if'      => 'Vui lòng nhập mã số thuế khi xuất hóa đơn VAT.',
        ];
    }
}
