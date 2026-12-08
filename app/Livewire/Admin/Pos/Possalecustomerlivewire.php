<?php

namespace App\Livewire\Admin\Pos;

use App\Models\Admin\Customer\Customer;

trait Possalecustomerlivewire
{
    public $customer, $customerphone;
    public $searchcustomerlist = [];
    public $customerhighlightIndex = 0;

    public function updatedcustomerphone()
    {
        if ($this->customerphone == '' && strlen($this->customerphone) < 10) {
            $this->form['customer_id'] = null;
            $this->form['current_credit_point'] = null;
            $this->form['available_credit_point'] = null;
            $this->form['credited_point'] = null;

            $this->customerphone = null;
            $this->form['customer_phone'] = null;
            $this->form['customer_name'] = null;
            $this->form['customer_email'] = null;
        }
        $this->searchcustomerlist = Customer::where('phone', 'like', '%' . $this->customerphone . '%')
            ->take(6)
            ->get();
    }

    public function entercustomer()
    {
        $customer = $this->searchcustomerlist[$this->customerhighlightIndex] ?? null;
        if ($customer) {
            $higlightcustomer = $this->searchcustomerlist[$this->customerhighlightIndex];
            $this->clickcustomer($higlightcustomer['id']);
        }
    }

    public function clickcustomer($customer_id)
    {

        $this->customer = Customer::find($customer_id);
        $this->form['customer_id'] = $this->customer->id;
        $this->form['current_credit_point'] = $this->customer->credit_point;
        $this->form['available_credit_point'] = $this->customer->credit_point;
        $this->form['credited_point'] = $this->customer->credit_point;

        $this->customerphone = $this->customer->phone;
        $this->form['customer_phone'] = $this->customerphone;
        $this->form['customer_name'] = $this->customer->name;
        $this->form['customer_email'] = $this->customer->email;
        $this->searchcustomerlist = [];

        $this->validate();

    }

    public function customerincrement()
    {
        if ($this->customerhighlightIndex === count($this->searchcustomerlist) - 1) {
            $this->customerhighlightIndex = 0;
            return;
        }

        $this->customerhighlightIndex++;
    }

    public function customerdecrement()
    {

        if ($this->customerhighlightIndex === 0) {
            $this->customerhighlightIndex = count($this->searchcustomerlist) - 1;
            return;
        }

        $this->customerhighlightIndex--;
    }

}
