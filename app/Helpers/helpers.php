<?php

if (!function_exists('getCompanyId')) {
    function getCompanyId() {
        if (auth('admin')->check()) {
            return auth('admin')->user()->id; // Admin's ID is the company ID
        } elseif (auth('user')->check()) {
            return auth('user')->user()->company_id;
        }
        return null; // Return null if no valid user is authenticated
    }
}
