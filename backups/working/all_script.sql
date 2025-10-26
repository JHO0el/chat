CREATE DEFINER=`root`@`localhost` PROCEDURE `new_procedure`()
BEGIN

-- ALTER TABLE test_crm.tblcompanies
-- ADD COLUMN logo VARCHAR(255),
-- ADD COLUMN address VARCHAR(255),
-- ADD COLUMN city VARCHAR(100),
-- ADD COLUMN state VARCHAR(100),
-- ADD COLUMN phonenumber VARCHAR(20),
-- ADD COLUMN country_id INT;

-- ALTER TABLE test_crm.tblcompanies
-- ADD CONSTRAINT fk_tblcountries_companyid
-- FOREIGN KEY (country_id) REFERENCES test_crm.tblcountries(country_id);

-- Actualización de la tabla tbluser_meta
ALTER TABLE test_crm.tbluser_meta
ADD COLUMN companyid INT;

UPDATE test_crm.tbluser_meta
SET companyid = 1;

ALTER TABLE test_crm.tbluser_meta
ADD CONSTRAINT fk_tbluser_meta_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- actualizaciaon de la tabla emailtemplate add isadmin

ALTER TABLE test_crm.tblemailtemplates
ADD COLUMN isadmin INT;

    ALTER TABLE test_crm.tblstaff
ADD COLUMN superadmin INT;

    ALTER TABLE test_crm.tblstaff
ADD COLUMN is_verified INT;

    ALTER TABLE test_crm.tblstaff
ADD COLUMN confirm_token INT;



-- Actualización de la tabla tbltickets_status
ALTER TABLE test_crm.tbltickets_status
ADD COLUMN companyid INT;

UPDATE test_crm.tbltickets_status
SET companyid = 1;

ALTER TABLE test_crm.tbltickets_status
ADD CONSTRAINT fk_tbltickets_status_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tbltickets_priorities
ALTER TABLE test_crm.tbltickets_priorities
ADD COLUMN companyid INT;

UPDATE test_crm.tbltickets_priorities
SET companyid = 1;

ALTER TABLE test_crm.tbltickets_priorities
ADD CONSTRAINT fk_tbltickets_priorities_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tbltickets_predefined_replies
ALTER TABLE test_crm.tbltickets_predefined_replies
ADD COLUMN companyid INT;

UPDATE test_crm.tbltickets_predefined_replies
SET companyid = 1;

ALTER TABLE test_crm.tbltickets_predefined_replies
ADD CONSTRAINT fk_tbltickets_predefined_replies_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tbltickets
ALTER TABLE test_crm.tbltickets
ADD COLUMN companyid INT;

UPDATE test_crm.tbltickets
SET companyid = 1;

ALTER TABLE test_crm.tbltickets
ADD CONSTRAINT fk_tbltickets_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tbltaxes
ALTER TABLE test_crm.tbltaxes
ADD COLUMN companyid INT;

UPDATE test_crm.tbltaxes
SET companyid = 1;

ALTER TABLE test_crm.tbltaxes
ADD CONSTRAINT fk_tbltaxes_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tbltasks
ALTER TABLE test_crm.tbltasks
ADD COLUMN companyid INT;

UPDATE test_crm.tbltasks
SET companyid = 1;

ALTER TABLE test_crm.tbltasks
ADD CONSTRAINT fk_tbltasks_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tbltask_assigned
ALTER TABLE test_crm.tbltask_assigned
ADD COLUMN companyid INT;

UPDATE test_crm.tbltask_assigned
SET companyid = 1;

ALTER TABLE test_crm.tbltask_assigned
ADD CONSTRAINT fk_tbltask_assigned_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tbltags
ALTER TABLE test_crm.tbltags
ADD COLUMN companyid INT;

UPDATE test_crm.tbltags
SET companyid = 1;

ALTER TABLE test_crm.tbltags
ADD CONSTRAINT fk_tbltags_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblstaff
ALTER TABLE test_crm.tblstaff
ADD COLUMN companyid INT;

UPDATE test_crm.tblstaff
SET companyid = 1;

ALTER TABLE test_crm.tblstaff
ADD CONSTRAINT fk_tblstaff_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblservices
ALTER TABLE test_crm.tblservices
ADD COLUMN companyid INT;

UPDATE test_crm.tblservices
SET companyid = 1;

ALTER TABLE test_crm.tblservices
ADD CONSTRAINT fk_tblservices_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblsales_activity
ALTER TABLE test_crm.tblsales_activity
ADD COLUMN companyid INT;

UPDATE test_crm.tblsales_activity
SET companyid = 1;

ALTER TABLE test_crm.tblsales_activity
ADD CONSTRAINT fk_tblsales_activity_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblroles
ALTER TABLE test_crm.tblroles
ADD COLUMN companyid INT;

UPDATE test_crm.tblroles
SET companyid = 1;

ALTER TABLE test_crm.tblroles
ADD CONSTRAINT fk_tblroles_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblreminders
ALTER TABLE test_crm.tblreminders
ADD COLUMN companyid INT;

UPDATE test_crm.tblreminders
SET companyid = 1;

ALTER TABLE test_crm.tblreminders
ADD CONSTRAINT fk_tblreminders_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblproposals
ALTER TABLE test_crm.tblproposals
ADD COLUMN companyid INT;

UPDATE test_crm.tblproposals
SET companyid = 1;

ALTER TABLE test_crm.tblproposals
ADD CONSTRAINT fk_tblproposals_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblprojects
ALTER TABLE test_crm.tblprojects
ADD COLUMN companyid INT;

UPDATE test_crm.tblprojects
SET companyid = 1;

ALTER TABLE test_crm.tblprojects
ADD CONSTRAINT fk_tblprojects_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblproject_settings
ALTER TABLE test_crm.tblproject_settings
ADD COLUMN companyid INT;

UPDATE test_crm.tblproject_settings
SET companyid = 1;

ALTER TABLE test_crm.tblproject_settings
ADD CONSTRAINT fk_tblproject_settings_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblproject_activity
ALTER TABLE test_crm.tblproject_activity
ADD COLUMN companyid INT;

UPDATE test_crm.tblproject_activity
SET companyid = 1;

ALTER TABLE test_crm.tblproject_activity
ADD CONSTRAINT fk_tblproject_activity_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblpayment_modes
ALTER TABLE test_crm.tblpayment_modes
ADD COLUMN companyid INT;

UPDATE test_crm.tblpayment_modes
SET companyid = 1;

ALTER TABLE test_crm.tblpayment_modes
ADD CONSTRAINT fk_tblpayment_modes_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblnotes
ALTER TABLE test_crm.tblnotes
ADD COLUMN companyid INT;

UPDATE test_crm.tblnotes
SET companyid = 1;

ALTER TABLE test_crm.tblnotes
ADD CONSTRAINT fk_tblnotes_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblleads_status
ALTER TABLE test_crm.tblleads_status
ADD COLUMN companyid INT;

UPDATE test_crm.tblleads_status
SET companyid = 1;

ALTER TABLE test_crm.tblleads_status
ADD CONSTRAINT fk_tblleads_status_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblleads_sources
ALTER TABLE test_crm.tblleads_sources
ADD COLUMN companyid INT;

UPDATE test_crm.tblleads_sources
SET companyid = 1;

ALTER TABLE test_crm.tblleads_sources
ADD CONSTRAINT fk_tblleads_sources_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblleads_activity
ALTER TABLE test_crm.tblleads_activity
ADD COLUMN companyid INT;

UPDATE test_crm.tblleads_activity
SET companyid = 1;

ALTER TABLE test_crm.tblleads_activity
ADD CONSTRAINT fk_tblleads_activity_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblleads
ALTER TABLE test_crm.tblleads
ADD COLUMN companyid INT;

UPDATE test_crm.tblleads
SET companyid = 1;

ALTER TABLE test_crm.tblleads
ADD CONSTRAINT fk_tblleads_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tbllead_activity_log
ALTER TABLE test_crm.tbllead_activity_log
ADD COLUMN companyid INT;

UPDATE test_crm.tbllead_activity_log
SET companyid = 1;

ALTER TABLE test_crm.tbllead_activity_log
ADD CONSTRAINT fk_tbllead_activity_log_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblitems
ALTER TABLE test_crm.tblitems
ADD COLUMN companyid INT;

UPDATE test_crm.tblitems
SET companyid = 1;

ALTER TABLE test_crm.tblitems
ADD CONSTRAINT fk_tblitems_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblinvoices
ALTER TABLE test_crm.tblinvoices
ADD COLUMN companyid INT;

UPDATE test_crm.tblinvoices
SET companyid = 1;

ALTER TABLE test_crm.tblinvoices
ADD CONSTRAINT fk_tblinvoices_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblinvoicepaymentrecords
ALTER TABLE test_crm.tblinvoicepaymentrecords
ADD COLUMN companyid INT;

UPDATE test_crm.tblinvoicepaymentrecords
SET companyid = 1;

ALTER TABLE test_crm.tblinvoicepaymentrecords
ADD CONSTRAINT fk_tblinvoicepaymentrecords_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblgoals
ALTER TABLE test_crm.tblgoals
ADD COLUMN companyid INT;

UPDATE test_crm.tblgoals
SET companyid = 1;

ALTER TABLE test_crm.tblgoals
ADD CONSTRAINT fk_tblgoals_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblexpenses_categories
ALTER TABLE test_crm.tblexpenses_categories
ADD COLUMN companyid INT;

UPDATE test_crm.tblexpenses_categories
SET companyid = 1;

ALTER TABLE test_crm.tblexpenses_categories
ADD CONSTRAINT fk_tblexpenses_categories_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblexpenses
ALTER TABLE test_crm.tblexpenses
ADD COLUMN companyid INT;

UPDATE test_crm.tblexpenses
SET companyid = 1;

ALTER TABLE test_crm.tblexpenses
ADD CONSTRAINT fk_tblexpenses_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblevents
ALTER TABLE test_crm.tblevents
ADD COLUMN companyid INT;

UPDATE test_crm.tblevents
SET companyid = 1;

ALTER TABLE test_crm.tblevents
ADD CONSTRAINT fk_tblevents_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblestimates
ALTER TABLE test_crm.tblestimates
ADD COLUMN companyid INT;

UPDATE test_crm.tblestimates
SET companyid = 1;

ALTER TABLE test_crm.tblestimates
ADD CONSTRAINT fk_tblestimates_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblestimate_requests
ALTER TABLE test_crm.tblestimate_requests
ADD COLUMN companyid INT;

UPDATE test_crm.tblestimate_requests
SET companyid = 1;

ALTER TABLE test_crm.tblestimate_requests
ADD CONSTRAINT fk_tblestimate_requests_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblestimate_request_status
ALTER TABLE test_crm.tblestimate_request_status
ADD COLUMN companyid INT;

UPDATE test_crm.tblestimate_request_status
SET companyid = 1;

ALTER TABLE test_crm.tblestimate_request_status
ADD CONSTRAINT fk_tblestimate_request_status_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblestimate_request_forms
ALTER TABLE test_crm.tblestimate_request_forms
ADD COLUMN companyid INT;

UPDATE test_crm.tblestimate_request_forms
SET companyid = 1;

ALTER TABLE test_crm.tblestimate_request_forms
ADD CONSTRAINT fk_tblestimate_request_forms_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblemailtemplates
ALTER TABLE test_crm.tblemailtemplates
ADD COLUMN companyid INT;

UPDATE test_crm.tblemailtemplates
SET companyid = 1;

ALTER TABLE test_crm.tblemailtemplates
ADD CONSTRAINT fk_tblemailtemplates_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tbldepartments
ALTER TABLE test_crm.tbldepartments
ADD COLUMN companyid INT;

UPDATE test_crm.tbldepartments
SET companyid = 1;

ALTER TABLE test_crm.tbldepartments
ADD CONSTRAINT fk_tbldepartments_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblcustomfields
ALTER TABLE test_crm.tblcustomfields
ADD COLUMN companyid INT;

UPDATE test_crm.tblcustomfields
SET companyid = 1;

ALTER TABLE test_crm.tblcustomfields
ADD CONSTRAINT fk_tblcustomfields_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblcustomers_groups
ALTER TABLE test_crm.tblcustomers_groups
ADD COLUMN companyid INT;

UPDATE test_crm.tblcustomers_groups
SET companyid = 1;

ALTER TABLE test_crm.tblcustomers_groups
ADD CONSTRAINT fk_tblcustomers_groups_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblcustomer_groups
ALTER TABLE test_crm.tblcustomer_groups
ADD COLUMN companyid INT;

UPDATE test_crm.tblcustomer_groups
SET companyid = 1;

ALTER TABLE test_crm.tblcustomer_groups
ADD CONSTRAINT fk_tblcustomer_groups_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblcurrencies
ALTER TABLE test_crm.tblcurrencies
ADD COLUMN companyid INT;

UPDATE test_crm.tblcurrencies
SET companyid = 1;

ALTER TABLE test_crm.tblcurrencies
ADD CONSTRAINT fk_tblcurrencies_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblcreditnotes
ALTER TABLE test_crm.tblcreditnotes
ADD COLUMN companyid INT;

UPDATE test_crm.tblcreditnotes
SET companyid = 1;

ALTER TABLE test_crm.tblcreditnotes
ADD CONSTRAINT fk_tblcreditnotes_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblcreditnote_refunds
ALTER TABLE test_crm.tblcreditnote_refunds
ADD COLUMN companyid INT;

UPDATE test_crm.tblcreditnote_refunds
SET companyid = 1;

ALTER TABLE test_crm.tblcreditnote_refunds
ADD CONSTRAINT fk_tblcreditnote_refunds_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblcontracts_types
ALTER TABLE test_crm.tblcontracts_types
ADD COLUMN companyid INT;

UPDATE test_crm.tblcontracts_types
SET companyid = 1;

ALTER TABLE test_crm.tblcontracts_types
ADD CONSTRAINT fk_tblcontracts_types_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblcontracts
ALTER TABLE test_crm.tblcontracts
ADD COLUMN companyid INT;

UPDATE test_crm.tblcontracts
SET companyid = 1;

ALTER TABLE test_crm.tblcontracts
ADD CONSTRAINT fk_tblcontracts_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblcontacts
ALTER TABLE test_crm.tblcontacts
ADD COLUMN companyid INT;

UPDATE test_crm.tblcontacts
SET companyid = 1;

ALTER TABLE test_crm.tblcontacts
ADD CONSTRAINT fk_tblcontacts_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblclients
ALTER TABLE test_crm.tblclients
ADD COLUMN companyid INT;

UPDATE test_crm.tblclients
SET companyid = 1;

ALTER TABLE test_crm.tblclients
ADD CONSTRAINT fk_tblclients_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblannouncements
ALTER TABLE test_crm.tblannouncements
ADD COLUMN companyid INT;

UPDATE test_crm.tblannouncements
SET companyid = 1;

ALTER TABLE test_crm.tblannouncements
ADD CONSTRAINT fk_tblannouncements_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

-- Actualización de la tabla tblactivity_log
ALTER TABLE test_crm.tblactivity_log
ADD COLUMN companyid INT;

UPDATE test_crm.tblactivity_log
SET companyid = 1;

ALTER TABLE test_crm.tblactivity_log
ADD CONSTRAINT fk_tblactivity_log_companyid
FOREIGN KEY (companyid) REFERENCES test_crm.tblcompanies(id);

END
