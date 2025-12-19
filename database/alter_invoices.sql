-- Add tenant_id to invoices for rent collection
ALTER TABLE invoices ADD COLUMN tenant_id INT NULL AFTER user_id;
ALTER TABLE invoices ADD FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE SET NULL;