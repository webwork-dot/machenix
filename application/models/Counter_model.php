<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Counter_model extends CI_Model
{
	/**
	 * Pending Payment Collection count for the company receiving transfers.
	 */
	public function pending_payment_collection($company_id = null)
	{
		if ($company_id === null || $company_id === '') {
			$company_id = (int) ($this->session->userdata('company_id') ?: 0);
		} else {
			$company_id = (int) $company_id;
		}

		if ($company_id <= 0) {
			return 0;
		}

		$row = $this->db->query(
			"SELECT COUNT(id) AS cnt
			 FROM transferred_cash
			 WHERE company_to_id = ?
			   AND is_deleted = 0
			   AND (is_approved = 0 OR is_approved IS NULL)",
			[$company_id]
		)->row();

		return (int) ($row->cnt ?? 0);
	}

	/**
	 * Pending Payment Reconciliation count (unapproved customer receipts).
	 */
	public function pending_payment_reconciliation($company_id = null)
	{
		if ($company_id === null || $company_id === '') {
			$company_id = (int) ($this->session->userdata('company_id') ?: 0);
		} else {
			$company_id = (int) $company_id;
		}

		if ($company_id <= 0) {
			return 0;
		}

		$row = $this->db->query(
			"SELECT COUNT(id) AS cnt
			 FROM customer_payment
			 WHERE company_id = ?
			   AND is_deleted = 0
			   AND (type = 'customer' OR type IS NULL OR type = '')
			   AND (is_approved = 0 OR is_approved IS NULL)",
			[$company_id]
		)->row();

		return (int) ($row->cnt ?? 0);
	}

	/**
	 * Pending Payment Reconciliation count across all companies (All Payment scope).
	 */
	public function pending_payment_reconciliation_all()
	{
		$row = $this->db->query(
			"SELECT COUNT(id) AS cnt
			 FROM customer_payment
			 WHERE is_deleted = 0
			   AND (type = 'customer' OR type IS NULL OR type = '')
			   AND (is_approved = 0 OR is_approved IS NULL)"
		)->row();

		return (int) ($row->cnt ?? 0);
	}

	/**
	 * Bank Book Pending Transfer count (cheque reverse transfers awaiting approval).
	 */
	public function pending_bank_transfer($company_id = null)
	{
		if ($company_id === null || $company_id === '') {
			$company_id = (int) ($this->session->userdata('company_id') ?: 0);
		} else {
			$company_id = (int) $company_id;
		}

		if ($company_id <= 0) {
			return 0;
		}

		$row = $this->db->query(
			"SELECT COUNT(id) AS cnt
			 FROM transferred_cash
			 WHERE company_id = ?
			   AND is_deleted = 0
			   AND LOWER(method_from) = 'cheque'
			   AND IFNULL(is_reverse, 0) = 1
			   AND (is_approved = 0 OR is_approved IS NULL)",
			[$company_id]
		)->row();

		return (int) ($row->cnt ?? 0);
	}

	/**
	 * Cash Book Pending Transfer count (cash reverse transfers awaiting approval).
	 */
	public function pending_cash_transfer($company_id = null)
	{
		if ($company_id === null || $company_id === '') {
			$company_id = (int) ($this->session->userdata('company_id') ?: 0);
		} else {
			$company_id = (int) $company_id;
		}

		if ($company_id <= 0) {
			return 0;
		}

		$row = $this->db->query(
			"SELECT COUNT(id) AS cnt
			 FROM transferred_cash
			 WHERE company_id = ?
			   AND is_deleted = 0
			   AND LOWER(method_from) = 'cash'
			   AND IFNULL(is_reverse, 0) = 1
			   AND (is_approved = 0 OR is_approved IS NULL)",
			[$company_id]
		)->row();

		return (int) ($row->cnt ?? 0);
	}
}
