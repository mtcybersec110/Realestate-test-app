-- Add assigned_vendor to maintenance_requests
ALTER TABLE maintenance_requests ADD COLUMN assigned_vendor INT NULL AFTER status;
ALTER TABLE maintenance_requests ADD FOREIGN KEY (assigned_vendor) REFERENCES vendors(id) ON DELETE SET NULL;