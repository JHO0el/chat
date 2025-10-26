CREATE DEFINER=`root`@`localhost` PROCEDURE `GenerateDataWithCompanyId`(IN id INT)
BEGIN
    INSERT INTO `tblcontracts_types` (
									`name`,
									`companyid`) VALUES ('Contrato de Servicios', id);


    INSERT INTO `tblcurrencies` (
`symbol`,
`name`,
`decimal_separator`,
`thousand_separator`,
`placement`,
`isdefault`,
`companyid`) VALUES ('Bs.', 'BOB', '.', ',', 'before', 1, id),
                                       ('$', 'USD', '.', ',', 'before', 0, id);

    INSERT INTO `tblcustomers_groups` (
`name`,
`companyid`) VALUES ('Lead', id),
                                             ('Potencial', id),
                                             ('Contrato', id),
                                             ('Venta', id),
                                             ('Comentario Facebook', id),
                                             ('Instagram', id),
                                             ('WhatsApp', id);

    INSERT INTO `tbldepartments` (
`name`,
`imap_username`,
`email`,
`email_from_header`,
`host`,
`password`,
`encryption`,
`folder`,
`delete_after_import`,
`calendar_id`,
`hidefromclient`,
`companyid`) VALUES ('Comercial', '', '', 0, '', '', '', 'INBOX', 0, NULL, 0, id);



    INSERT INTO `tblestimate_request_status`(
`name`,
`statusorder`,
`color`,
`flag`,
`companyid`) VALUES ('Cancelled', 1, '#808080', 'cancelled', id),
                                                    ('Processing', 2, '#007bff', 'processing', id),
                                                    ('Completed', 3, '#28a745', 'completed', id);




    INSERT INTO `tblexpenses_categories` (
`name`,
`description`,
`companyid`) VALUES ('GASTOS OPERATIVOS', 'GASTOS DE OPERACION DEL NEGOCIO', id),
                                                ('COMPRAS PARA VENTAS', 'PRODUTOS PARA VENTAS', id);

    INSERT INTO `tblitems` (
`description`,
`long_description`,
`rate`,
`tax`,
`tax2`,
`unit`,
`group_id`,
`rate_currency_3`,
`companyid`) VALUES ('LICENCIA ANUAL STANDAR', 'Acceso al sistema por 365 días. Una Sucursal y un Usuario.', 3500.00, NULL, NULL, '', 0, 0.00, id);


    INSERT INTO `tblleads_activity` (
`name`,
`color`,
`activityorder`,
`isdefault`,
`companyid`) VALUES ('Llamar', '#FF7261', 1, 0, id),
                                           ('Sesión', '#0271ac', 2, 0, id),
                                           ('Vista insitu', '#ac02a4', 4, 0, id),
                                           ('Capacitación', '#02a4ac', 6, 0, id),
                                           ('Soporte', '#000000', 5, 0, id);



    INSERT INTO `tblleads_sources` (
`name`,
`companyid`) VALUES ('Google', 1),
                                          ('Comentario Facebook', 1),
                                          ('Whatsapp', 1),
                                          ('Lead', 1),
                                          ('Instagram', 1),
                                          ('Lead Antiguo', 1),
                                          ('Referido', 1);



    INSERT INTO `tblleads_status` (
`name`,
`statusorder`,
`color`,
`isdefault`,
`companyid`) VALUES ('Contactado', 2, 'primary', 0, id),
                                         ('Validado', 3, 'success', 0, id),
                                         ('Sesionado', 4, 'secondary', 0, id),
                                         ('Negociación', 5, 'info', 0, id),
                                         ('Cierre', 6, 'danger', 0, id),
                                         ('Ganado', 7, 'success', 0, id),
                                         ('Perdido', 8, 'warning', 0, id),
                                         ('Creado', 1, 'primary', 0, id);




    INSERT INTO `tblpayment_modes` (
`name`,
`description`,
`show_on_pdf`,
`invoices_only`,
`expenses_only`,
`selected_by_default`,
`active`,
`companyid`) VALUES ('Transferencia Bancaria', '', 0, 0, 0, 1, 1, id),
                                          ('Efectivo', '', 0, 0, 0, 0, 1, id);




    INSERT INTO `tblroles` (
`name`,
`permissions`,
`companyid`) VALUES ('Ejecutivo de Ventas', 'a:20:{s:9:\"contracts\";a:1:{i:0;s:8:\"view_own\";}s:12:\"credit_notes\";a:1:{i:0;s:8:\"view_own\";}s:9:\"customers\";a:1:{i:0;s:6:\"create\";}s:15:\"email_templates\";a:1:{i:0;s:4:\"view\";}s:9:\"estimates\";a:1:{i:0;s:8:\"view_own\";}s:8:\"expenses\";a:1:{i:0;s:8:\"view_own\";}s:8:\"invoices\";a:1:{i:0;s:8:\"view_own\";}s:5:\"items\";a:1:{i:0;s:4:\"view\";}s:14:\"knowledge_base\";a:1:{i:0;s:4:\"view\";}s:8:\"payments\";a:1:{i:0;s:4:\"view\";}s:9:\"proposals\";a:3:{i:0;s:8:\"view_own\";i:1;s:6:\"create\";i:2;s:4:\"edit\";}s:7:\"reports\";a:1:{i:0;s:4:\"view\";}s:5:\"roles\";a:1:{i:0;s:4:\"view\";}s:8:\"settings\";a:1:{i:0;s:4:\"view\";}s:5:\"staff\";a:1:{i:0;s:4:\"view\";}s:13:\"subscriptions\";a:1:{i:0;s:8:\"view_own\";}s:5:\"tasks\";a:3:{i:0;s:4:\"view\";i:1;s:6:\"create\";i:2;s:4:\"edit\";}s:16:\"estimate_request\";a:1:{i:0;s:8:\"view_own\";}s:5:\"leads\";a:1:{i:0;s:4:\"view\";}s:5:\"goals\";a:1:{i:0;s:4:\"view\";}}', id);




    INSERT INTO `tbltags` (
`name`,
`companyid`) VALUES ('WEB', id),
                                 ('APP', id);




    INSERT INTO `tbltaxes` (
`name`,
`taxrate`,
`companyid`) VALUES ('IGV', 18.00, id);




    INSERT INTO `tbltickets_priorities` (
`name`,
`companyid`) VALUES ('Bajo', id),
                                               ('Medio', id),
                                               ('Alto', id);



    INSERT INTO `tbltickets_status` (
`name`,
`isdefault`,
`statuscolor`,
`statusorder`,
`companyid`) VALUES ('Abierto',1, '#ff2d42', 1, id),
                                           ('En progreso', 0, '#84c529', 2, id),
                                           ('Respondido', 0, '#0000ff', 3, id),
                                           ('En espera', 0, '#c0c0c0', 4, id),
                                           ('Cerrado', 0, '#03a9f4', 5, id);

END
