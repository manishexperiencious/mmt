<?php

declare(strict_types=1);

namespace OtaCore\Database;

defined('ABSPATH') || exit;

final class Schema
{
    public static function createTables(): void
    {
        global $wpdb;

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $prefix = $wpdb->prefix;
        $charset = $wpdb->get_charset_collate();

        $tables = [
            "CREATE TABLE {$prefix}ota_locations (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  code varchar(16) NOT NULL,
  type varchar(20) NOT NULL,
  name varchar(150) NOT NULL,
  city varchar(100) NOT NULL,
  country varchar(100) NOT NULL,
  country_code varchar(4) NOT NULL,
  search_text varchar(255) NOT NULL,
  popularity int(11) NOT NULL DEFAULT 0,
  is_active tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY  (id),
  UNIQUE KEY uq_code_type (code, type),
  KEY idx_search_pop (type, popularity, city),
  FULLTEXT KEY ft_search (search_text)
) {$charset};",

            "CREATE TABLE {$prefix}ota_fx_rates (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  base_currency varchar(8) NOT NULL DEFAULT 'INR',
  quote_currency varchar(8) NOT NULL,
  rate decimal(18,6) NOT NULL,
  source varchar(40) NOT NULL DEFAULT 'static_seed',
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY uq_pair (base_currency, quote_currency)
) {$charset};",

            "CREATE TABLE {$prefix}ota_bookings (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  booking_ref varchar(32) NOT NULL,
  pnr varchar(32) DEFAULT NULL,
  idempotency_key varchar(80) NOT NULL,
  user_id bigint(20) unsigned DEFAULT NULL,
  contact_email varchar(190) NOT NULL,
  contact_phone varchar(32) NOT NULL,
  vertical varchar(24) NOT NULL,
  supplier_source varchar(40) NOT NULL,
  supplier_ref varchar(80) DEFAULT NULL,
  state varchar(32) NOT NULL,
  currency varchar(8) NOT NULL DEFAULT 'INR',
  base_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  tax_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  special_fare_discount decimal(12,2) NOT NULL DEFAULT 0.00,
  gst_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  convenience_fee decimal(12,2) NOT NULL DEFAULT 0.00,
  zero_cancel_addon decimal(12,2) NOT NULL DEFAULT 0.00,
  discount_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  cancellation_fee decimal(12,2) NOT NULL DEFAULT 0.00,
  total_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  coupon_code varchar(40) DEFAULT NULL,
  itinerary_json longtext NOT NULL,
  travellers_json longtext NOT NULL,
  pricing_json longtext NOT NULL,
  travel_date date DEFAULT NULL,
  expires_at datetime DEFAULT NULL,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY uq_booking_ref (booking_ref),
  UNIQUE KEY uq_idempotency (idempotency_key),
  KEY idx_user_state (user_id, state),
  KEY idx_email_ref (contact_email, booking_ref),
  KEY idx_state_created (state, created_at)
) {$charset};",

            "CREATE TABLE {$prefix}ota_payments (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  payment_ref varchar(40) NOT NULL,
  booking_id bigint(20) unsigned NOT NULL,
  gateway varchar(32) NOT NULL,
  gateway_order_id varchar(100) DEFAULT NULL,
  gateway_payment_id varchar(100) DEFAULT NULL,
  amount decimal(12,2) NOT NULL,
  currency varchar(8) NOT NULL,
  status varchar(24) NOT NULL,
  webhook_event_id varchar(100) DEFAULT NULL,
  payload_hash varchar(64) DEFAULT NULL,
  refund_ref varchar(100) DEFAULT NULL,
  refund_amount decimal(12,2) DEFAULT NULL,
  refunded_at datetime DEFAULT NULL,
  failure_reason varchar(255) DEFAULT NULL,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY uq_payment_ref (payment_ref),
  UNIQUE KEY uq_webhook_event (gateway, webhook_event_id),
  KEY idx_booking (booking_id),
  KEY idx_gateway_order (gateway, gateway_order_id)
) {$charset};",

            "CREATE TABLE {$prefix}ota_coupon_redemptions (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  coupon_post_id bigint(20) unsigned NOT NULL,
  coupon_code varchar(40) NOT NULL,
  booking_id bigint(20) unsigned NOT NULL,
  user_key_hash varchar(64) NOT NULL,
  status varchar(16) NOT NULL DEFAULT 'held',
  discount_amount decimal(12,2) NOT NULL,
  expires_at datetime DEFAULT NULL,
  redeemed_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY uq_booking_coupon (booking_id, coupon_post_id),
  KEY idx_coupon_status (coupon_post_id, status),
  KEY idx_coupon_user (coupon_post_id, user_key_hash)
) {$charset};",

            "CREATE TABLE {$prefix}ota_travellers (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  full_name varchar(120) NOT NULL,
  dob date DEFAULT NULL,
  gender varchar(16) DEFAULT NULL,
  nationality varchar(4) DEFAULT NULL,
  doc_type varchar(24) DEFAULT NULL,
  doc_number_enc text DEFAULT NULL,
  doc_expiry date DEFAULT NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY idx_user (user_id)
) {$charset};",

            "CREATE TABLE {$prefix}ota_enquiries (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  enquiry_ref varchar(32) NOT NULL,
  type varchar(32) NOT NULL,
  target_post_id bigint(20) unsigned DEFAULT NULL,
  full_name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  phone varchar(32) NOT NULL,
  travel_date date DEFAULT NULL,
  travellers_count int(11) NOT NULL DEFAULT 1,
  budget varchar(60) DEFAULT NULL,
  notes text DEFAULT NULL,
  status varchar(24) NOT NULL DEFAULT 'new',
  crm_sync_status varchar(24) NOT NULL DEFAULT 'pending',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY uq_enquiry_ref (enquiry_ref),
  KEY idx_status_created (status, created_at)
) {$charset};",

            "CREATE TABLE {$prefix}ota_cms_sources (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  slug varchar(40) NOT NULL,
  label varchar(100) NOT NULL,
  adapter_type varchar(40) NOT NULL,
  endpoint_url varchar(255) NOT NULL,
  route_prefix varchar(100) DEFAULT NULL,
  env_key_ref varchar(80) DEFAULT NULL,
  timeout_ms int(11) NOT NULL DEFAULT 1500,
  is_enabled tinyint(1) NOT NULL DEFAULT 0,
  config_json longtext DEFAULT NULL,
  last_health_status varchar(24) DEFAULT 'unknown',
  last_checked_at datetime DEFAULT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY uq_slug (slug)
) {$charset};",

            "CREATE TABLE {$prefix}ota_cache_tags (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  tag varchar(150) NOT NULL,
  cache_key varchar(190) NOT NULL,
  expires_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY idx_tag (tag),
  KEY idx_expires (expires_at)
) {$charset};",

            "CREATE TABLE {$prefix}ota_audit_logs (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  correlation_id varchar(64) NOT NULL,
  actor varchar(100) NOT NULL,
  entity_type varchar(40) NOT NULL,
  entity_id varchar(64) NOT NULL,
  action varchar(64) NOT NULL,
  meta_json longtext DEFAULT NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY idx_entity (entity_type, entity_id),
  KEY idx_corr (correlation_id),
  KEY idx_created (created_at)
) {$charset};",
        ];

        foreach ($tables as $sql) {
            dbDelta($sql);
        }
    }
}
