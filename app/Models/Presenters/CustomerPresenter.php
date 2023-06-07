<?php

namespace App\Models\Presenters;

trait CustomerPresenter
{
    public function getAddressAttribute(): string
    {
        if ($this->street || $this->barangay || $this->municipality) {
            if ($this->street && !$this->barangay && !$this->municipality) {
                $customerStreet = $this->street ? $this->street : '';
            } else {
                $customerStreet = $this->street ? $this->street . ', ' : '';
            }
            $customerBarangay = $this->barangay ? $this->barangay->name . ', ' : '';
            $customerMunicipality = $this->municipality ? $this->municipality->name : '';

            return $customerStreet . $customerBarangay . $customerMunicipality;
        }

        return 'asd';
    }
}
