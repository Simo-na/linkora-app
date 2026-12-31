<?php
declare(strict_types=1);

const APP_NAME = 'LINKORA';
const BASE_URL = '/linkora_app';
const UPLOAD_PROFILE_DIR = __DIR__ . '/../uploads/profiles/';
const MAX_PROFILE_IMAGE_SIZE = 2_000_000;
const ALLOWED_PROFILE_IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
const UPLOAD_SERVICE_DIR = __DIR__ . '/../uploads/services/';
const MAX_SERVICE_IMAGE_SIZE = 5_000_000;
const ALLOWED_SERVICE_IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
const UPLOAD_CATEGORY_DIR = __DIR__ . '/../uploads/categories/';
const MAX_CATEGORY_IMAGE_SIZE = 5_000_000;
const ALLOWED_CATEGORY_IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
const SIMBOCK_CENTER_LAT = 3.8189;
const SIMBOCK_CENTER_LNG = 11.4820;
const SIMBOCK_SERVICE_RADIUS_KM = 8.0;

const REQUEST_STATUSES = ['pending', 'accepted', 'rejected', 'in_progress', 'awaiting_customer_confirmation', 'completed', 'cancelled'];
const PROVIDER_AVAILABILITY_STATUSES = ['available', 'busy', 'unavailable'];
const PAYMENT_METHODS = ['bank_transfer', 'mobile_money'];
const PAYMENT_STATUSES = ['pending_verification', 'paid_held', 'released', 'rejected', 'refunded'];
const WITHDRAWAL_STATUSES = ['pending', 'approved', 'rejected', 'paid'];
