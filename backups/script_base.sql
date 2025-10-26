CREATE DEFINER=`root`@`localhost` PROCEDURE `GenerateDataWithCompanyId`(IN id INT)
BEGIN
    INSERT INTO `tblcontracts_types` (`name`,
									`companyid`) VALUES ('Contrato de Servicios', id);

    INSERT INTO `tblcurrencies` (`symbol`,
                                `name`,
                                `decimal_separator`,
                                `thousand_separator`,
                                `placement`,
                                `isdefault`,
                                `companyid`) VALUES ('Bs.', 'BOB', '.', ',', 'before', 1, id),
                                                                    ('$', 'USD', '.', ',', 'before', 0, id);

    INSERT INTO `tblcustomers_groups` (`name`,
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

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('client', 'new-client-created', 'spanish', 'Nuevo Contacto Registrado (Email de Bienvenida)', 'Bienvenida', 'Estimado/a {contact_firstname} {contact_lastname}<br /><br />Gracias por registrarte en el Sistema CRM de <strong>{companyname}</strong>.<br /><br />Queremos darte la bienvenida.<br /><br />Por favor, contáctanos si necesitas ayuda.<br /><br />Haz clic aquí para ver tu perfil: <a href="{crm_url}">{crm_url}</a><br /><br />Saludos cordiales,<br />{email_signature}<br /><br />(Este es un correo electrónico automatizado, por favor no respondas a esta dirección de correo electrónico)', '{companyname} | CRM', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('invoice', 'invoice-send-to-client', 'spanish', 'Enviar Factura al Cliente', 'Factura con número {invoice_number} creada', '<span style="font-size: 12pt;">Estimado/a {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;">Hemos preparado la siguiente factura para ti: <strong># {invoice_number}</strong></span><br /><br /><span style="font-size: 12pt;"><strong>Estado de la factura</strong>: {invoice_status}</span><br /><br /><span style="font-size: 12pt;">Puedes ver la factura en el siguiente enlace: <a href="{invoice_link}">{invoice_number}</a></span><br /><br /><span style="font-size: 12pt;">Por favor, contáctanos para más información.</span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('ticket', 'new-ticket-opened-admin', 'spanish', 'Nuevo Ticket de Soporte Abierto (Abierto por Personal, Enviado al Cliente)', 'Nuevo Ticket de Soporte Abierto', '<span style="font-size: 12pt;">Hola {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;">Se ha abierto un nuevo ticket de soporte.</span><br /><br /><span style="font-size: 12pt;"><strong>Asunto:</strong> {ticket_subject}</span><br /><span style="font-size: 12pt;"><strong>Departamento:</strong> {ticket_department}</span><br /><span style="font-size: 12pt;"><strong>Prioridad:</strong> {ticket_priority}<br /></span><br /><span style="font-size: 12pt;"><strong>Mensaje del ticket:</strong></span><br /><span style="font-size: 12pt;">{ticket_message}</span><br /><br /><span style="font-size: 12pt;">Puedes ver el ticket en el siguiente enlace: <a href="{ticket_public_url}">#{ticket_id}</a><br /><br />Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('ticket', 'ticket-reply', 'spanish', 'Respuesta a Ticket (Enviado al Cliente)', 'Nueva Respuesta a Ticket', '<span style="font-size: 12pt;">Hola {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;">Tienes una nueva respuesta al ticket <a href="{ticket_public_url}">#{ticket_id}</a></span><br /><br /><span style="font-size: 12pt;"><strong>Asunto del Ticket:</strong> {ticket_subject}<br /></span><br /><span style="font-size: 12pt;"><strong>Mensaje del Ticket:</strong></span><br /><span style="font-size: 12pt;">{ticket_message}</span><br /><br /><span style="font-size: 12pt;">Puedes ver el ticket en el siguiente enlace: <a href="{ticket_public_url}">#{ticket_id}</a></span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('ticket', 'ticket-autoresponse', 'spanish', 'Nuevo Ticket Abierto - Respuesta Automática', 'Nuevo Ticket de Soporte Abierto', '<span style="font-size: 12pt;">Hola {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;">Gracias por contactar a nuestro equipo de soporte. Se ha abierto un ticket de soporte para tu solicitud. Serás notificado cuando se realice una respuesta por correo electrónico.</span><br /><br /><span style="font-size: 12pt;"><strong>Asunto:</strong> {ticket_subject}</span><br /><span style="font-size: 12pt;"><strong>Departamento:</strong> {ticket_department}</span><br /><span style="font-size: 12pt;"><strong>Prioridad:</strong> {ticket_priority}</span><br /><br /><span style="font-size: 12pt;"><strong>Mensaje del Ticket:</strong></span><br /><span style="font-size: 12pt;">{ticket_message}</span><br /><br /><span style="font-size: 12pt;">Puedes ver el ticket en el siguiente enlace: <a href="{ticket_public_url}">#{ticket_id}</a></span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('invoice', 'invoice-payment-recorded', 'spanish', 'Registro de Pago de Factura (Enviado al Cliente)', 'Registro de Pago de Factura', '<span style="font-size: 12pt;">Hola {contact_firstname}&nbsp;{contact_lastname}<br /><br /></span>Gracias por el pago. Encuentra los detalles del pago a continuación:<br /><br />-------------------------------------------------<br /><br />Cantidad:&nbsp;<strong>{payment_total}<br /></strong>Fecha:&nbsp;<strong>{payment_date}</strong><br />Número de factura:&nbsp;<span style="font-size: 12pt;"><strong># {invoice_number}<br /><br /></strong></span>-------------------------------------------------<br /><br />Siempre puedes ver la factura de este pago en el siguiente enlace:&nbsp;<a href="{invoice_link}"><span style="font-size: 12pt;">{invoice_number}</span></a><br /><br />Esperamos con interés trabajar contigo.<br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('invoice', 'invoice-overdue-notice', 'spanish', 'Aviso de Factura Vencida', 'Aviso de Factura Vencida - {invoice_number}', '<span style="font-size: 12pt;">Hola {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;">Este es un aviso de factura vencida para la factura <strong># {invoice_number}</strong></span><br /><br /><span style="font-size: 12pt;">Esta factura venció el: {invoice_duedate}</span><br /><br /><span style="font-size: 12pt;">Puedes ver la factura en el siguiente enlace: <a href="{invoice_link}">{invoice_number}</a></span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('invoice', 'invoice-already-send', 'spanish', 'Factura ya Enviada al Cliente', 'Factura # {invoice_number} ', '<span style="font-size: 12pt;">Hola {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;">A tu solicitud, aquí está la factura con número <strong># {invoice_number}</strong></span><br /><br /><span style="font-size: 12pt;">Puedes ver la factura en el siguiente enlace: <a href="{invoice_link}">{invoice_number}</a></span><br /><br /><span style="font-size: 12pt;">Por favor, contáctanos para más información.</span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('ticket', 'new-ticket-created-staff', 'english', 'Nuevo Ticket Creado (Abierto por Cliente, Enviado a Miembros del Personal)', 'Nuevo Ticket Creado', '<span style="font-size: 12pt;">Se ha abierto un nuevo ticket de soporte.</span><br /><br /><span style="font-size: 12pt;"><strong>Asunto</strong>: {ticket_subject}</span><br /><span style="font-size: 12pt;"><strong>Departamento</strong>: {ticket_department}</span><br /><span style="font-size: 12pt;"><strong>Prioridad</strong>: {ticket_priority}<br /></span><br /><span style="font-size: 12pt;"><strong>Mensaje del ticket:</strong></span><br /><span style="font-size: 12pt;">{ticket_message}</span><br /><br /><span style="font-size: 12pt;">Puedes ver el ticket en el siguiente enlace: <a href="{ticket_url}">#{ticket_id}</a></span><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('estimate', 'estimate-send-to-client', 'english', 'Enviar Presupuesto al Cliente', 'Presupuesto # {estimate_number} creado', '<span style="font-size: 12pt;">Estimado/a {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;">Por favor encuentra el presupuesto adjunto <strong># {estimate_number}</strong></span><br /><br /><span style="font-size: 12pt;"><strong>Estado del presupuesto:</strong> {estimate_status}</span><br /><br /><span style="font-size: 12pt;">Puedes ver el presupuesto en el siguiente enlace: <a href="{estimate_link}">{estimate_number}</a></span><br /><br /><span style="font-size: 12pt;">Esperamos tu comunicación.</span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}<br /></span>', '{companyname} | CRM', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('ticket', 'ticket-reply-to-admin', 'spanish', 'Respuesta a Ticket (Enviado a Staff)', 'Nueva respuesta al ticket de soporte', '<span style="font-size: 12pt;">Nueva respuesta al ticket de soporte de {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;"><strong>Asunto</strong>: {ticket_subject}</span><br /><span style="font-size: 12pt;"><strong>Departamento</strong>: {ticket_department}</span><br /><span style="font-size: 12pt;"><strong>Prioridad</strong>: {ticket_priority}</span><br /><br /><span style="font-size: 12pt;"><strong>Mensaje del ticket:</strong></span><br /><span style="font-size: 12pt;">{ticket_message}</span><br /><br /><span style="font-size: 12pt;">Puede ver el ticket en el siguiente enlace: <a href="{ticket_url}">#{ticket_id}</a></span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('estimate', 'estimate-already-send', 'spanish', 'Estimado ya enviado al cliente', 'Estimado # {estimate_number}', '<span style="font-size: 12pt;">Estimado/a {contact_firstname} {contact_lastname}</span><br /> <br /><span style="font-size: 12pt;">Gracias por su solicitud de estimado.</span><br /> <br /><span style="font-size: 12pt;">Puede ver el estimado en el siguiente enlace: <a href="{estimate_link}">{estimate_number}</a></span><br /> <br /><span style="font-size: 12pt;">Por favor, contáctenos para más información.</span><br /> <br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('contract', 'contract-expiration', 'spanish', 'Recordatorio de vencimiento de contrato (Enviado a contactos del cliente)', 'Recordatorio de vencimiento de contrato', '<span style="font-size: 12pt;">Estimado/a {client_company}</span><br /><br /><span style="font-size: 12pt;">Este es un recordatorio de que el siguiente contrato vencerá pronto:</span><br /><br /><span style="font-size: 12pt;"><strong>Asunto:</strong> {contract_subject}</span><br /><span style="font-size: 12pt;"><strong>Descripción:</strong> {contract_description}</span><br /><span style="font-size: 12pt;"><strong>Fecha de inicio:</strong> {contract_datestart}</span><br /><span style="font-size: 12pt;"><strong>Fecha de fin:</strong> {contract_dateend}</span><br /><br /><span style="font-size: 12pt;">Por favor, contáctenos para más información.</span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('tasks', 'task-assigned', 'spanish', 'Nueva tarea asignada (Enviado a Staff)', 'Nueva tarea asignada para ti - {task_name}', '<span style="font-size: 12pt;">Estimado/a {staff_firstname}</span><br /><br /><span style="font-size: 12pt;">Se te ha asignado una nueva tarea:</span><br /><br /><span style="font-size: 12pt;"><strong>Nombre:</strong> {task_name}<br /></span><strong>Fecha de inicio:</strong> {task_startdate}<br /><span style="font-size: 12pt;"><strong>Fecha de vencimiento:</strong> {task_duedate}</span><br /><span style="font-size: 12pt;"><strong>Prioridad:</strong> {task_priority}<br /><br /></span><span style="font-size: 12pt;"><span>Puedes ver la tarea en el siguiente enlace</span>: <a href="{task_link}">{task_name}</a></span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('tasks', 'task-added-as-follower', 'spanish', 'Miembro del staff añadido como seguidor en tarea (Enviado a Staff)', 'Has sido añadido como seguidor en la tarea - {task_name}', '<span style="font-size: 12pt;">Hola {staff_firstname}<br /></span><br /><span style="font-size: 12pt;">Se te ha añadido como seguidor en la siguiente tarea:</span><br /><br /><span style="font-size: 12pt;"><strong>Nombre:</strong> {task_name}</span><br /><span style="font-size: 12pt;"><strong>Fecha de inicio:</strong> {task_startdate}</span><br /><br /><span>Puedes ver la tarea en el siguiente enlace</span><span>: </span><a href="{task_link}">{task_name}</a><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('tasks', 'task-commented', 'spanish', 'Nuevo Comentario en Tarea (Enviado a Personal)', 'Nuevo Comentario en Tarea - {task_name}', 'Estimado {staff_firstname}<br /><br />Se ha realizado un comentario en la siguiente tarea:<br /><br /><strong>Nombre:</strong> {task_name}<br /><strong>Comentario:</strong> {task_comment}<br /><br />Puede ver la tarea en el siguiente enlace: <a href="{task_link}">{task_name}</a><br /><br />Saludos cordiales,<br />{email_signature}', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('tasks', 'task-added-attachment', 'spanish', 'Nuevo Adjunto en Tarea (Enviado a Personal)', 'Nuevo Adjunto en Tarea - {task_name}', 'Hola {staff_firstname}<br /><br /><strong>{task_user_take_action}</strong> agregó un adjunto en la siguiente tarea:<br /><br /><strong>Nombre:</strong> {task_name}<br /><br />Puede ver la tarea en el siguiente enlace: <a href="{task_link}">{task_name}</a><br /><br />Saludos cordiales,<br />{email_signature}', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('estimate', 'estimate-declined-to-staff', 'spanish', 'Presupuesto Rechazado (Enviado a Personal)', 'Cliente Rechazó el Presupuesto', '<span style="font-size: 12pt;">Hola</span><br /> <br /><span style="font-size: 12pt;">El cliente ({client_company}) ha rechazado el presupuesto con número <strong># {estimate_number}</strong></span><br /> <br /><span style="font-size: 12pt;">Puede ver el presupuesto en el siguiente enlace: <a href="{estimate_link}">{estimate_number}</a></span><br /> <br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('estimate', 'estimate-accepted-to-staff', 'spanish', 'Presupuesto Aceptado (Enviado a Personal)', 'Cliente Aceptó el Presupuesto', '<span style="font-size: 12pt;">Hola</span><br /> <br /><span style="font-size: 12pt;">El cliente ({client_company}) ha aceptado el presupuesto con número <strong># {estimate_number}</strong></span><br /> <br /><span style="font-size: 12pt;">Puede ver el presupuesto en el siguiente enlace: <a href="{estimate_link}">{estimate_number}</a></span><br /> <br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('proposals', 'proposal-client-accepted', 'spanish', 'Acción del Cliente - Aceptado (Enviado a Personal)', 'Cliente Aceptó Propuesta', '<div>Hola<br /> <br />El cliente <strong>{proposal_proposal_to}</strong> ha aceptado la siguiente propuesta:<br /> <br /><strong>Número:</strong> {proposal_number}<br /><strong>Asunto:</strong> {proposal_subject}<br /><strong>Total:</strong> {proposal_total}<br /> <br />Vea la propuesta en el siguiente enlace: <a href="{proposal_link}">{proposal_number}</a><br /> <br />Saludos cordiales,<br />{email_signature}</div>
    <div>&nbsp;</div>
    <div>&nbsp;</div>
    <div>&nbsp;</div>', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('proposals', 'proposal-send-to-customer', 'spanish', 'Enviar Propuesta a Cliente', 'Propuesta con Número {proposal_number} Creada', 'Estimado/a {proposal_proposal_to}<br /><br />Adjuntamos nuestra propuesta.<br /><br />Esta propuesta es válida hasta: {proposal_open_till}<br />Puede ver la propuesta en el siguiente enlace: <a href="{proposal_link}">{proposal_number}</a><br /><br />No dude en comentar en línea si tiene alguna pregunta.<br /><br />Esperamos su respuesta.<br /><br />Saludos cordiales,<br />{email_signature}', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('proposals', 'proposal-client-declined', 'spanish', 'Acción del Cliente - Rechazado (Enviado a Personal)', 'Cliente Rechazó Propuesta', 'Hola<br /> <br />El cliente <strong>{proposal_proposal_to}</strong> ha rechazado la propuesta <strong>{proposal_subject}</strong><br /> <br />Vea la propuesta en el siguiente enlace <a href="{proposal_link}">{proposal_number}</a>&nbsp;o desde el área de administración.<br /> <br />Saludos cordiales,<br />{email_signature}', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('proposals', 'proposal-client-thank-you', 'spanish', 'Email de Agradecimiento (Enviado al Cliente Después de Aceptar)', 'Gracias por Aceptar Propuesta', 'Estimado/a {proposal_proposal_to}<br /> <br />Gracias por aceptar la propuesta.<br /> <br />Esperamos hacer negocios juntos.<br /> <br />Nos pondremos en contacto lo antes posible.<br /> <br />Saludos cordiales,<br />{email_signature}', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('proposals', 'proposal-comment-to-client', 'spanish', 'Nuevo Comentario  (Enviado a Cliente/Lead)', 'Nuevo Comentario de Propuesta', 'Estimado/a {proposal_proposal_to}<br /> <br />Se ha realizado un nuevo comentario en la siguiente propuesta: <strong>{proposal_number}</strong><br /> <br />Puede ver y responder al comentario en el siguiente enlace: <a href="{proposal_link}">{proposal_number}</a><br /> <br />Saludos cordiales,<br />{email_signature}', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('proposals', 'proposal-comment-to-admin', 'spanish', 'Nuevo Comentario (Enviado a Personal) ', 'Nuevo Comentario de Propuesta', 'Hola<br /> <br />Se ha realizado un nuevo comentario en la propuesta <strong>{proposal_subject}</strong><br /> <br />Puede ver y responder al comentario en el siguiente enlace: <a href="{proposal_link}">{proposal_number}</a>&nbsp;o desde el área de administración.<br /> <br />{email_signature}', '{companyname} | CRM', '', 0, 1, 1, id, 0);


    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('estimate', 'estimate-thank-you-to-customer', 'spanish', 'Correo de Agradecimiento (Enviado al Cliente Después de Aceptar)', 'Gracias por aceptar el presupuesto', '<span style="font-size: 12pt;">Estimado {contact_firstname} {contact_lastname}</span><br /> <br /><span style="font-size: 12pt;">Gracias por aceptar el presupuesto.</span><br /> <br /><span style="font-size: 12pt;">Esperamos hacer negocios con usted.</span><br /> <br /><span style="font-size: 12pt;">Nos pondremos en contacto con usted lo antes posible.</span><br /> <br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('tasks', 'task-deadline-notification', 'spanish', 'Recordatorio de Plazo de Tarea - Enviado a Miembros Asignados', 'Recordatorio de Plazo de Tarea', 'Recordatorio de Plazo de Tarea', 'Hola {staff_firstname}&nbsp;{staff_lastname}<br /><br />Este es un correo electrónico automatizado de {companyname}.<br /><br />El plazo de la tarea <strong>{task_name}</strong> es el <strong>{task_duedate}</strong>. <br />Esta tarea aún no está terminada.<br /><br />Puede ver la tarea en el siguiente enlace: <a href="{task_link}">{task_name}</a><br /><br />Saludos,<br />{email_signature}', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('contract', 'send-contract', 'spanish', 'Enviar Contrato al Cliente', 'Contrato - {contract_subject}', '<p><span style="font-size: 12pt;">Hola&nbsp;{contact_firstname}&nbsp;{contact_lastname}</span><br /><br /><span style="font-size: 12pt;">Adjuntamos el contrato <a href="{contract_link}">{contract_subject}</a>.<br /><br />Descripción: {contract_description}<br /><br /></span><span style="font-size: 12pt;">Esperamos tener noticias suyas pronto.</span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span></p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('invoice', 'spanish', 'Registro de Pago de Factura (Enviado a Personal)', 'Nuevo Pago de Factura', '<span style="font-size: 12pt;">Hola</span><br /><br /><span style="font-size: 12pt;">El cliente ha registrado un pago para la factura <strong># {invoice_number}</strong></span><br /> <br /><span style="font-size: 12pt;">Puede ver la factura en el siguiente enlace: <a href="{invoice_link}">{invoice_number}</a></span><br /> <br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    -- Continuar con las demás consultas ajustando según el mismo patrón.

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('ticket', 'spanish', 'Cierre Automático de Ticket', 'Ticket Cerrado Automáticamente', '<p><span style="font-size: 12pt;">Hola {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;">El ticket {ticket_subject} ha sido cerrado automáticamente debido a la inactividad.</span><br /><br /><span style="font-size: 12pt;"><strong>Número de Ticket</strong>: <a href="{ticket_public_url}">{ticket_id}</a></span><br /><span style="font-size: 12pt;"><strong>Departamento</strong>: {ticket_department}</span><br /><span style="font-size: 12pt;"><strong>Prioridad:</strong> {ticket_priority}</span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span></p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('project', 'spanish', 'Nueva Discusión de Proyecto (Enviado a Miembros del Proyecto)', 'Nueva Discusión de Proyecto Creada - {project_name}', '<p>Hola {staff_firstname}<br /><br />Se ha creado una nueva discusión de proyecto por {discussion_creator}<br /><br /><strong>Asunto:</strong> {discussion_subject}<br /><strong>Descripción:</strong> {discussion_description}<br /><br />Puede ver la discusión en el siguiente enlace: <a href="{discussion_link}">{discussion_subject}</a><br /><br />Saludos,<br />{email_signature}</p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    -- Continuar con las últimas consultas ajustando según el mismo patrón.
    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('project', 'spanish', 'Nueva Discusión de Proyecto Creada - Enviado a Contactos del Cliente', 'Nueva Discusión de Proyecto Creada - {project_name}', '<p>Hola {contact_firstname} {contact_lastname}<br /><br />Se ha creado una nueva discusión de proyecto por {discussion_creator}<br /><br /><strong>Asunto:</strong> {discussion_subject}<br /><strong>Descripción:</strong> {discussion_description}<br /><br />Puede ver la discusión en el siguiente enlace: <a href="{discussion_link}">{discussion_subject}</a><br /><br />Saludos,<br />{email_signature}</p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('project', 'spanish', 'Nuevo Archivo(s) de Proyecto Cargado(s) (Enviado a Contactos del Cliente)', 'Nuevo Archivo(s) de Proyecto Cargado(s) - {project_name}', '<p>Hola {contact_firstname} {contact_lastname}<br /><br />Se ha cargado un nuevo archivo en <strong>{project_name}</strong> por <strong>{file_creator}</strong><br /><br />Puede ver el proyecto en el siguiente enlace: <a href="{project_link}">{project_name}</a><br /><br />Para ver el archivo en nuestro CRM puede hacer clic en el siguiente enlace: <a href="{discussion_link}">{discussion_subject}</a><br /><br />Saludos,<br />{email_signature}</p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    -- Continuar con las últimas consultas ajustando según el mismo patrón.

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('project', 'spanish', 'Nuevo Archivo(s) de Proyecto Cargado(s) (Enviado a Miembros del Proyecto)', 'Nuevo Archivo(s) de Proyecto Cargado(s) - {project_name}', '<p>Hola&nbsp;{staff_firstname}</p>
    <p>Se ha cargado un nuevo archivo en&nbsp;<strong>{project_name}</strong> por&nbsp;<strong>{file_creator}</strong></p>
    <p>Puede ver el proyecto en el siguiente enlace: <a href="{project_link}">{project_name}<br /></a><br />Para ver&nbsp;el archivo puede hacer clic en el siguiente enlace: <a href="{discussion_link}">{discussion_subject}</a></p>
    <p>Saludos,<br />{email_signature}</p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('project', 'spanish', 'Nuevo Comentario de Discusión (Enviado a Contactos del Cliente)', 'Nuevo Comentario de Discusión', '<p><span style="font-size: 12pt;">Hola {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;">Se ha realizado un nuevo comentario en la discusión <strong>{discussion_subject}</strong> por <strong>{comment_creator}</strong></span><br /><br /><span style="font-size: 12pt;"><strong>Asunto de la Discusión:</strong> {discussion_subject}</span><br /><span style="font-size: 12pt;"><strong>Comentario:</strong> {discussion_comment}</span><br /><br /><span style="font-size: 12pt;">Puede ver la discusión en el siguiente enlace: <a href="{discussion_link}">{discussion_subject}</a></span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span></p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('project', 'spanish', 'Nuevo Comentario de Discusión (Enviado a Miembros del Proyecto)', 'Nuevo Comentario de Discusión', '<p>Hola {staff_firstname}<br /><br />Se ha realizado un nuevo comentario en la discusión <strong>{discussion_subject}</strong> por <strong>{comment_creator}</strong><br /><br /><strong>Asunto de la Discusión:</strong> {discussion_subject}<br /><strong>Comentario:</strong> {discussion_comment}<br /><br />Puede ver la discusión en el siguiente enlace: <a href="{discussion_link}">{discussion_subject}</a><br /><br />Saludos,<br />{email_signature}</p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);


    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('project', 'staff-added-as-project-member', 'spanish', 'Personal Añadido como Miembro del Proyecto', 'Nuevo proyecto asignado a ti', '<p>Hola {staff_firstname}<br /><br />Se te ha asignado un nuevo proyecto.<br /><br />Puedes ver el proyecto en el siguiente enlace: <a href="{project_link}">{project_name}</a><br /><br />{email_signature}</p>', '{companyname} | CRM', '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('estimate', 'estimate-expiry-reminder', 'spanish', 'Recordatorio de Vencimiento de Estimación', 'Recordatorio de Vencimiento de Estimación', '<p><span style="font-size: 12pt;">Hola {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;">La estimación con el número <strong># {estimate_number}</strong> vencerá el <strong>{estimate_expirydate}</strong></span><br /><br /><span style="font-size: 12pt;">Puedes ver la estimación en el siguiente enlace: <a href="{estimate_link}">{estimate_number}</a></span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span></p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('proposals', 'proposal-expiry-reminder', 'spanish', 'Recordatorio de Vencimiento de Propuesta', 'Recordatorio de Vencimiento de Propuesta', '<p>Hola {proposal_proposal_to}<br /><br />La propuesta {proposal_number}&nbsp;vencerá el <strong>{proposal_open_till}</strong><br /><br />Puedes ver la propuesta en el siguiente enlace: <a href="{proposal_link}">{proposal_number}</a><br /><br />Saludos,<br />{email_signature}</p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    -- INSERT INTO crm_.tblemailtemplates
    -- (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    -- VALUES('staff', 'new-staff-created', 'spanish', 'Nuevo Personal Creado (Correo de Bienvenida)', 'Has sido añadido como miembro de nuestro CRM', '<p>Hola {staff_firstname}<br /><br />Has sido añadido como miembro en nuestro CRM.<br /><br />Utiliza las siguientes credenciales para iniciar sesión:<br /><br /><strong>Email:</strong> {staff_email}<br /><strong>Contraseña:</strong> {password}<br /><br />Haz clic <a href="{admin_url}">aquí</a> para acceder al panel.<br /><br />Saludos,<br />{email_signature}</p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    -- INSERT INTO crm_.tblemailtemplates
    -- (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    -- VALUES('client', 'contact-forgot-password', 'spanish', 'Olvidó la Contraseña', 'Crear Nueva Contraseña', '<h2>Crea una nueva contraseña</h2>
    -- ¿Olvidaste tu contraseña? <br /> Para crear una nueva contraseña, simplemente sigue este enlace:<br /> <br /><a href="{reset_password_url}">Restablecer Contraseña</a><br /> <br /> Recibiste este correo electrónico porque fue solicitado por un usuario de {companyname}. Esto es parte del procedimiento para crear una nueva contraseña en el sistema. Si NO solicitaste una nueva contraseña, ignora este correo electrónico y tu contraseña seguirá siendo la misma. <br /><br /> {email_signature}', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    -- INSERT INTO crm_.tblemailtemplates
    -- (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    -- VALUES('client', 'contact-password-reseted', 'spanish', 'Restablecimiento de Contraseña - Confirmación', 'Tu contraseña ha sido cambiada', '<strong><span style="font-size: 14pt;">Has cambiado tu contraseña.</span><br /></strong><br /> Por favor, guárdala en tus registros para no olvidarla.<br /> <br /> Tu dirección de correo electrónico para iniciar sesión es: {contact_email}<br /><br /> Si no fuiste tú, por favor contáctanos.<br /><br />{email_signature}', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    -- INSERT INTO crm_.tblemailtemplates
    -- (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    -- VALUES('client', 'contact-set-password', 'spanish', 'Configurar Nueva Contraseña', 'Configurar nueva contraseña en {companyname}', '<h2><span style="font-size: 14pt;">Configura tu nueva contraseña en {companyname}</span></h2>
    -- Utiliza el siguiente enlace para configurar tu nueva contraseña:<br /><br /><a href="{set_password_url}">Configurar nueva contraseña</a><br /><br />Guárdala en tus registros para no olvidarla.<br /><br />Por favor configura tu nueva contraseña en <strong>48 horas</strong>. Después de ese tiempo, no podrás cambiarla porque este enlace expirará.<br /><br />Puedes iniciar sesión en: <a href="{crm_url}">{crm_url}</a><br />Tu dirección de correo electrónico para iniciar sesión es: {contact_email}<br /><br />{email_signature}', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    -- INSERT INTO crm_.tblemailtemplates
    -- (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    -- VALUES('staff', 'staff-forgot-password', 'spanish', 'Olvidó la Contraseña', 'Crear Nueva Contraseña', '<h2><span style="font-size: 14pt;">Crea una nueva contraseña</span></h2>
    -- ¿Olvidaste tu contraseña? Para crear una nueva contraseña, simplemente sigue este enlace:<br /><br /><a href="{reset_password_url}">Restablecer Contraseña</a><br /><br />Recibiste este correo electrónico porque fue solicitado por un usuario de <strong>{companyname}</strong>. Esto es parte del procedimiento para crear una nueva contraseña en el sistema. Si NO solicitaste una nueva contraseña, por favor ignora este correo electrónico y tu contraseña seguirá siendo la misma.<br /><br />{email_signature}', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    -- INSERT INTO crm_.tblemailtemplates
    -- (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    -- VALUES('staff', 'staff-password-reseted', 'spanish', 'Restablecimiento de Contraseña - Confirmación', 'Tu contraseña ha sido cambiada', '<span style="font-size: 14pt;"><strong>Has cambiado tu contraseña.<br /></strong></span><br /> Por favor, guárdala en tus registros para no olvidarla.<br /> <br /> Tu dirección de correo electrónico para iniciar sesión es: {staff_email}<br /><br /> Si no fuiste tú, por favor contáctanos.<br /><br />{email_signature}', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('project', 'assigned-to-project', 'spanish', 'Nuevo Proyecto Creado (Enviado a Contactos del Cliente)', 'Nuevo Proyecto Creado', '
    <p>Hola {contact_firstname}&nbsp;{contact_lastname}</p>
    <p>Se ha asignado un nuevo proyecto a tu empresa.<br /><br /><strong>Nombre del Proyecto:</strong>&nbsp;{project_name}<br /><strong>Fecha de Inicio del Proyecto:</strong>&nbsp;{project_start_date}</p>
    <p>Puedes ver el proyecto en el siguiente enlace:&nbsp;<a href="{project_link}">{project_name}</a></p>
    <p>Esperamos tener noticias tuyas.<br /><br />Saludos,<br />{email_signature}</p>', '{companyname} | CRM',  '', 0, 1, 1, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES
    ('tasks', 'task-added-attachment-to-contacts', 'spanish', 'Nuevos Archivos Adjuntos en Tarea (Enviado a Contactos del Cliente)', 'Nuevo archivo adjunto en tarea - {task_name}', '<span>Hola {contact_firstname} {contact_lastname}</span><br /><br /><strong>{task_user_take_action}</strong><span> añadió un archivo adjunto en la siguiente tarea:</span><br /><br /><strong>Nombre:</strong><span> {task_name}</span><br /><br /><span>Puedes ver la tarea en el siguiente enlace: </span><a href="{task_link}">{task_name}</a><br /><br /><span>Saludos cordiales,</span><br /><span>{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 0, id, 0),
    ('tasks', 'task-commented-to-contacts', 'spanish', 'Nuevo Comentario en Tarea (Enviado a Contactos del Cliente)', 'Nuevo comentario en tarea - {task_name}', '<span>Estimado {contact_firstname} {contact_lastname}</span><br /><br /><span>Se ha realizado un comentario en la siguiente tarea:</span><br /><br /><strong>Nombre:</strong><span> {task_name}</span><br /><strong>Comentario:</strong><span> {task_comment}</span><br /><br /><span>Puedes ver la tarea en el siguiente enlace: </span><a href="{task_link}">{task_name}</a><br /><br /><span>Saludos cordiales,</span><br /><span>{email_signature}</span>', '{companyname} | CRM', '', 0, 1, 0, id, 0),
    ('leads', 'new-lead-assigned', 'spanish', 'Nuevo Lead Asignado a Miembro del Equipo', 'Nuevo lead asignado a ti', '<p>Hola {lead_assigned}<br /><br />Se te ha asignado un nuevo lead.<br /><br /><strong>Nombre del lead:</strong>&nbsp;{lead_name}<br /><strong>Email del lead:</strong>&nbsp;{lead_email}<br /><br />Puedes ver el lead en el siguiente enlace: <a href="{lead_link}">{lead_name}</a><br /><br />Saludos,<br />{email_signature}</p>', '{companyname} | CRM', '', 0, 1, 0, id, 1),
    ('client', 'client-statement', 'spanish', 'Estado de Cuenta - Resumen de la Cuenta', 'Estado de cuenta desde {statement_from} hasta {statement_to}', 'Estimado {contact_firstname} {contact_lastname}, <br /><br />Ha sido una gran experiencia trabajar contigo.<br /><br />Adjunto a este correo electrónico se encuentra una lista de todas las transacciones realizadas en el período entre {statement_from} y {statement_to}<br /><br />Tu saldo pendiente es de:&nbsp;{statement_balance_due}<br /><br />Por favor, contáctanos si necesitas más información.<br /> <br />Saludos cordiales,<br />{email_signature}', '{companyname} | CRM', '', 0, 1, 0, id, 0),
    ('ticket', 'ticket-assigned-to-admin', 'spanish', 'Nuevo Ticket Asignado (Enviado a Personal)', 'Se te ha asignado un nuevo ticket de soporte', '<p><span style="font-size: 12pt;">Hola</span></p>
    <p><span style="font-size: 12pt;">Se te ha asignado un nuevo ticket de soporte.</span><br /><br /><span style="font-size: 12pt;"><strong>Asunto</strong>: {ticket_subject}</span><br /><span style="font-size: 12pt;"><strong>Departamento</strong>: {ticket_department}</span><br /><span style="font-size: 12pt;"><strong>Prioridad</strong>: {ticket_priority}</span><br /><br /><span style="font-size: 12pt;"><strong>Mensaje del ticket:</strong></span><br /><span style="font-size: 12pt;">{ticket_message}</span><br /><br /><span style="font-size: 12pt;">Puedes ver el ticket en el siguiente enlace: <a href="{ticket_url}">#{ticket_id}</a></span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span></p>', '{companyname} | CRM', '', 0, 1, 0, id, 0),
    -- (52, 'client', 'new-client-registered-to-admin', 'spanish', 'Nuevo Registro de Cliente (Enviado a administradores)', 'Nuevo registro de cliente', 'Hola.<br /><br />Nuevo registro de cliente en tu portal de clientes:<br /><br /><strong>Nombre:</strong>&nbsp;{contact_firstname}<br /><strong>Apellido:</strong>&nbsp;{contact_lastname}<br /><strong>Compañía:</strong>&nbsp;{client_company}<br /><strong>Email:</strong>&nbsp;{contact_email}<br /><br />Saludos', '{companyname} | CRM', '', 0, 1, 0, id, 1),
    ('leads', 'new-web-to-lead-form-submitted', 'spanish', '{lead_name} - Hemos Recibido Tu Solicitud', 'Hola {lead_name}.<br /><br /><strong>Hemos recibido tu solicitud.</strong><br /><br />Este correo es para informarte que hemos recibido tu solicitud y nos pondremos en contacto contigo lo antes posible con más información.<br /><br />Saludos,<br />{email_signature}', '{companyname} | CRM', '', 0, 0, 0, id, 0),
    -- (54, 'staff', 'two-factor-authentication', 'spanish', 'Autenticación de Dos Factores', 'Confirma tu inicio de sesión', '<p>Hola {staff_firstname}</p>
    -- <p style="text-align: left;">Has recibido este correo electrónico porque has habilitado la autenticación de dos factores en tu cuenta.<br />Utiliza el siguiente código para confirmar tu inicio de sesión:</p>
    -- <p style="text-align: left;"><span style="font-size: 18pt;"><strong>{two_factor_auth_code}<br /><br /></strong><span style="font-size: 12pt;">{email_signature}</span><strong><br /><br /><br /><br /></strong></span></p>', '{companyname} | CRM', '', 0, 1, 0, id, 1),
    ('project', 'project-finished-to-customer', 'spanish', 'Proyecto Marcado como Terminado (Enviado a Contactos del Cliente)', 'Proyecto marcado como terminado', '<p>Hola&nbsp;{contact_firstname}&nbsp;{contact_lastname}</p>
    <p>Estás recibiendo este correo porque el proyecto&nbsp;<strong>{project_name}</strong> ha sido marcado como terminado. Este proyecto está asignado bajo tu compañía y queríamos mantenerte informado.<br /><br />Puedes ver el proyecto en el siguiente enlace:&nbsp;<a href="{project_link}">{project_name}</a></p>
    <p>Si tienes alguna pregunta, no dudes en contactarnos.<br /><br />Saludos cordiales,<br />{email_signature}</p>', '{companyname} | CRM', '', 0, 1, 0, id, 0);


    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('credit_note', 'credit-note-send-to-client', 'spanish', 'Enviar Nota de Crédito por Correo Electrónico', 'Nota de Crédito con Número #{credit_note_number} Creada', 'Estimado&nbsp;{contact_firstname}&nbsp;{contact_lastname}<br /><br />Hemos adjuntado la nota de crédito con número <strong>#{credit_note_number}</strong> para su referencia.<br /><br /><strong>Fecha:</strong>&nbsp;{credit_note_date}<br /><strong>Monto Total:</strong>&nbsp;{credit_note_total}<br /><br /><span style="font-size: 12pt;">Por favor, contáctenos para más información.</span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('tasks', 'task-status-change-to-staff', 'spanish', 'Cambio de Estado de Tarea (Enviado a Staff)', 'Estado de Tarea Cambiado', '<span style="font-size: 12pt;">Hola {staff_firstname}</span><br /><br /><span style="font-size: 12pt;"><strong>{task_user_take_action}</strong> marcó la tarea como <strong>{task_status}</strong></span><br /><br /><span style="font-size: 12pt;"><strong>Nombre:</strong> {task_name}</span><br /><span style="font-size: 12pt;"><strong>Fecha de Vencimiento:</strong> {task_duedate}</span><br /><br /><span style="font-size: 12pt;">Puedes ver la tarea en el siguiente enlace: <a href="{task_link}">{task_name}</a></span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM','', 1, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('tasks', 'task-status-change-to-contacts', 'spanish', 'Cambio de Estado de Tarea (Enviado a Contactos del Cliente)', 'Estado de Tarea Cambiado', '<span style="font-size: 12pt;">Hola {contact_firstname} {contact_lastname}</span><br /><br /><span style="font-size: 12pt;"><strong>{task_user_take_action}</strong> marcó la tarea como <strong>{task_status}</strong></span><br /><br /><span style="font-size: 12pt;"><strong>Nombre:</strong> {task_name}</span><br /><span style="font-size: 12pt;"><strong>Fecha de Vencimiento:</strong> {task_duedate}</span><br /><br /><span style="font-size: 12pt;">Puedes ver la tarea en el siguiente enlace: <a href="{task_link}">{task_name}</a></span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 1, 0, 0, id, 0);

    -- Los siguientes inserts no necesitan cambios en `language` ya que no están siendo traducidos

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('staff', 'reminder-email-staff', 'spanish', 'Correo de Recordatorio para Staff', '¡Tienes un Nuevo Recordatorio!', '<p>Hola&nbsp;{staff_firstname}<br /><br /><strong>Tienes un nuevo recordatorio&nbsp;vinculado a&nbsp;{staff_reminder_relation_name}!<br /><br />Descripción del recordatorio:</strong><br />{staff_reminder_description}<br /><br />Haz clic <a href="{staff_reminder_relation_link}">aquí</a> para ver&nbsp;<a href="{staff_reminder_relation_link}">{staff_reminder_relation_name}</a><br /><br />Saludos<br /><br /></p>', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    -- Los demás inserts siguen el mismo patrón de traducción y ajuste de campos, pero no necesitan cambios en `language`

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('contract', 'contract-comment-to-client', 'spanish', 'Nuevo Comentario (Enviado a Contactos del Cliente)', 'Nuevo Comentario en Contrato', 'Estimado {contact_firstname} {contact_lastname}<br /> <br />Se ha realizado un nuevo comentario en el siguiente contrato: <strong>{contract_subject}</strong><br /> <br />Puedes ver y responder al comentario en el siguiente enlace: <a href="{contract_link}">{contract_subject}</a><br /> <br />Saludos,<br />{email_signature}', '{companyname} | CRM', '', 1, 0, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('contract', 'contract-comment-to-admin', 'spanish', 'Nuevo Comentario (Enviado a Staff)', 'Nuevo Comentario en Contrato', 'Hola {staff_firstname}<br /><br />Se ha realizado un nuevo comentario en el contrato&nbsp;<strong>{contract_subject}</strong><br /><br />Puedes ver y responder al comentario en el siguiente enlace: <a href="{contract_link}">{contract_subject}</a>&nbsp;o desde el área de administración.<br /><br />{email_signature}', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('subscriptions', 'send-subscription', 'spanish', 'Enviar Suscripción al Cliente', 'Suscripción Creada', 'Hola&nbsp;{contact_firstname}&nbsp;{contact_lastname}<br /><br />Hemos preparado la suscripción&nbsp;<strong>{subscription_name}</strong> para tu empresa.<br /><br />Haz clic <a href="{subscription_link}">aquí</a> para revisar la suscripción y suscribirte.<br /><br />Saludos,<br />{email_signature}', '{companyname} | CRM', '', 1, 0, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('subscriptions', 'subscription-payment-failed', 'spanish', 'Pago de Suscripción Fallido', 'El pago de tu última factura ha fallado', 'Hola&nbsp;{contact_firstname}&nbsp;{contact_lastname}<br /><br />Lamentablemente, el pago de tu última factura para&nbsp;<strong>{subscription_name}</strong> fue rechazado.<br /><br />Esto puede deberse a un cambio en el número de tu tarjeta, la expiración de tu tarjeta, la cancelación de tu tarjeta de crédito, o que el emisor de la tarjeta no reconozca el pago y haya tomado medidas para prevenirlo.<br /><br />Por favor, actualiza tu información de pago lo antes posible iniciando sesión aquí:<br /><a href="{crm_url}/login">{crm_url}/login</a><br /><br />Saludos,<br />{email_signature}', '{companyname} | CRM', '', 1, 0, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('subscriptions', 'subscription-canceled', 'spanish', 'Suscripción Cancelada (Enviado al contacto principal del cliente)', 'Tu suscripción ha sido cancelada', 'Hola&nbsp;{contact_firstname}&nbsp;{contact_lastname}<br /><br />Tu suscripción&nbsp;<strong>{subscription_name} </strong>ha sido cancelada. Si tienes alguna pregunta, no dudes en contactarnos.<br /><br />Ha sido un placer hacer negocios contigo.<br /><br />Saludos,<br />{email_signature}', '{companyname} | CRM', '', 1, 0, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('subscriptions', 'subscription-payment-succeeded', 'spanish', 'Pago de Suscripción Exitoso (Enviado al contacto principal del cliente)', 'Recibo de Pago de Suscripción - {subscription_name}', 'Hola&nbsp;{contact_firstname}&nbsp;{contact_lastname}<br /><br />Este correo es para informarte que hemos recibido tu pago por la suscripción&nbsp;<strong>{subscription_name}&nbsp;</strong>de&nbsp;<strong><span>{payment_total}<br /><br /></span></strong>La factura asociada ahora tiene el estado&nbsp;<strong>{invoice_status}<br /></strong><br />Gracias por tu confianza.<br /><br />Saludos,<br />{email_signature}', '{companyname} | CRM', '', 1, 0, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('contract', 'contract-expiration-to-staff', 'spanish', 'Recordatorio de Expiración de Contrato (Enviado a Staff)', 'Recordatorio de Expiración de Contrato', 'Hola {staff_firstname}<br /><br /><span style="font-size: 12pt;">Este es un recordatorio de que el siguiente contrato expirará pronto:</span><br /><br /><span style="font-size: 12pt;"><strong>Asunto:</strong> {contract_subject}</span><br /><span style="font-size: 12pt;"><strong>Descripción:</strong> {contract_description}</span><br /><span style="font-size: 12pt;"><strong>Fecha de Inicio:</strong> {contract_datestart}</span><br /><span style="font-size: 12pt;"><strong>Fecha de Fin:</strong> {contract_dateend}</span><br /><br /><span style="font-size: 12pt;">Saludos cordiales,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('gdpr', 'gdpr-removal-request', 'spanish', 'Removal Request From Contact (Sent to administrators)', 'Data Removal Request Received', 'Hello&nbsp;{staff_firstname}&nbsp;{staff_lastname}<br /><br />Data removal has been requested by&nbsp;{contact_firstname} {contact_lastname}<br /><br />You can review this request and take proper actions directly from the admin area.', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('gdpr', 'gdpr-removal-request-lead', 'english', 'Removal Request From Lead (Sent to administrators)', 'Data Removal Request Received', 'Hello&nbsp;{staff_firstname}&nbsp;{staff_lastname}<br /><br />Data removal has been requested by {lead_name}<br /><br />You can review this request and take proper actions directly from the admin area.<br /><br />To view the lead inside the admin area click here:&nbsp;<a href="{lead_link}">{lead_link}</a>', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    -- INSERT INTO crm_.tblemailtemplates
    -- (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    -- VALUES('client', 'client-registration-confirmed', 'spanish', 'Registro de Cliente Confirmado', 'Tu registro ha sido confirmado', '<p>Estimado {contact_firstname} {contact_lastname}<br /><br />Te informamos que tu registro en&nbsp;{companyname} ha sido confirmado satisfactoriamente y tu cuenta está ahora activa.<br /><br />Puedes iniciar sesión en&nbsp;<a href="{crm_url}">{crm_url}</a> con el correo electrónico y la contraseña proporcionados durante el registro.<br
    -- /><br />Por favor, contáctanos si necesitas ayuda.<br /><br />Saludos,<br />{email_signature}</p>
    -- <p><br />(Este es un correo electrónico automático, por favor no respondas a esta dirección de correo electrónico)</p>', '{companyname} | CRM', '', 1, 0, 0, 0, 1);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('contract', 'contract-signed-to-staff', 'spanish', 'Contrato Firmado (Enviado a Staff)', 'Cliente Firmó un Contrato', 'Hola {staff_firstname}<br /><br />Un contrato con el asunto&nbsp;<strong>{contract_subject} </strong>ha sido firmado exitosamente por el cliente.<br /><br />Puedes ver el contrato en el siguiente enlace: <a href="{contract_link}">{contract_subject}</a>&nbsp;o desde el área de administración.<br /><br />{email_signature}', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('subscriptions', 'customer-subscribed-to-staff', 'spanish', 'Cliente Suscrito a una Suscripción (Enviado a administradores y creador de la suscripción)', 'Cliente Suscrito a una Suscripción', 'El cliente <strong>{client_company}</strong> se suscribió a una suscripción con nombre&nbsp;<strong>{subscription_name}</strong><br /><br /><strong>ID</strong>:&nbsp;{subscription_id}<br /><strong>Nombre de la Suscripción</strong>:&nbsp;{subscription_name}<br /><strong>Descripción de la Suscripción</strong>:&nbsp;{subscription_description}<br /><br />Puedes ver la suscripción haciendo clic <a href="{subscription_link}">aquí</a><br />
    <div style="text-align: center;"><span style="font-size: 10pt;">&nbsp;</span></div>
    Saludos,<br />{email_signature}<br /><br /><span style="font-size: 10pt;"><span style="color: #999999;">Estás recibiendo este correo electrónico porque eres administrador o eres el creador de la suscripción.</span></span>', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    -- INSERT INTO crm_.tblemailtemplates
    -- (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    -- VALUES('client', 'contact-verification-email', 'spanish', 'Verificación de Email (Enviado a Contacto Después de Registro)', 'Verificar Dirección de Correo Electrónico', '<p>Hola&nbsp;{contact_firstname}<br /><br />Por favor, haz clic en el botón de abajo para verificar tu dirección de correo electrónico.<br /><br /><a href="{email_verification_url}">Verificar Dirección de Correo Electrónico</a><br /><br />Si no creaste una cuenta, no se requiere ninguna acción adicional.</p>
    -- <p><br />{email_signature}</p>', '{companyname} | CRM', '', 1, 0, 0, 0, 1);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('client', 'new-customer-profile-file-uploaded-to-staff', 'spanish', 'Nuevos Archivos de Perfil del Cliente Cargados (Enviado a Staff)', 'Cliente Cargó Nuevos Archivos en Perfil', '¡Hola!<br /><br />Se han cargado nuevos archivos en el perfil del cliente ({client_company}) por&nbsp;{contact_firstname}<br /><br />Puedes revisar los archivos cargados en el área de administración haciendo clic <a href="{customer_profile_files_admin_link}">aquí</a> o en el siguiente enlace:&nbsp;{customer_profile_files_admin_link}<br /><br />{email_signature}', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('staff', 'event-notification-to-staff', 'english', 'Notificación de Evento (Calendario)', 'Evento Próximo - {event_title}', '¡Hola {staff_firstname}! <br /><br />Este es un recordatorio para el evento <a href=\\"{event_link}\\">{event_title}</a> programado para {event_start_date}. <br /><br />Saludos.', '', '', 0, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('subscriptions', 'subscription-payment-requires-action', 'english', 'Autorización de Tarjeta de Crédito Requerida - SCA', 'Importante: Confirma el pago de tu suscripción {subscription_name}', '<p>Hola {contact_firstname}</p>
    <p><strong>A veces tu banco requiere un paso adicional para asegurarse de que una transacción en línea haya sido autorizada.</strong><br /><br />Debido a la regulación europea para proteger a los consumidores, muchos pagos en línea ahora requieren autenticación de dos factores. Tu banco decide cuándo se requiere la autenticación para confirmar un pago, pero es posible que notes este paso cuando comiences a pagar por un servicio o cuando cambie el costo.<br /><br />Para pagar la suscripción <strong>{subscription_name}</strong>, deberás confirmar tu pago haciendo clic en el siguiente enlace: <strong><a href="{subscription_authorize_payment_link}">{subscription_authorize_payment_link}</a></strong><br /><br />Para ver la suscripción, por favor haz clic en el siguiente enlace: <a href="{subscription_link}"><span>{subscription_link}</span></a><br />o puedes iniciar sesión en nuestra área dedicada aquí: <a href="{crm_url}/login">{crm_url}/login</a> en caso de que desees actualizar tu tarjeta de crédito o ver las suscripciones a las que estás inscrito.<br /><br />Saludos,<br />{email_signature}</p>', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('invoice', 'invoice-due-notice', 'english', 'Aviso de Vencimiento de Factura', 'Tu {invoice_number} vencerá pronto', '<span style="font-size: 12pt;">Hola {contact_firstname} {contact_lastname}<br /><br /></span>Tu factura <span style="font-size: 12pt;"><strong># {invoice_number} </strong>vencerá el <strong>{invoice_duedate}</strong></span><br /><br /><span style="font-size: 12pt;">Puedes ver la factura en el siguiente enlace: <a href="{invoice_link}">{invoice_number}</a></span><br /><br /><span style="font-size: 12pt;">Saludos,</span><br /><span style="font-size: 12pt;">{email_signature}</span>', '{companyname} | CRM', '', 1, 0, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('estimate_request', 'estimate-request-submitted-to-staff', 'english', 'Solicitud de Estimación Enviada (Enviado a Staff)', 'Nueva Solicitud de Estimación Enviada', '<span> Hola,&nbsp;</span><br /><br />{estimate_request_email} envió una solicitud de estimación a través del formulario {estimate_request_form_name}.<br /><br />Puedes ver la solicitud en el siguiente enlace: <a href="{estimate_request_link}">{estimate_request_link}</a><br /><br />==<br /><br />{estimate_request_submitted_data}<br /><br />Saludos,<br /><span>{email_signature}</span>', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('estimate_request', 'estimate-request-assigned', 'spanish', 'Solicitud de Estimación Asignada (Enviado a Staff)', 'Nueva Solicitud de Estimación Asignada', '<span> Hola {estimate_request_assigned},&nbsp;</span><br /><br />La solicitud de estimación #{estimate_request_id} ha sido asignada a ti.<br /><br />Puedes ver la solicitud en el siguiente enlace: <a href="{estimate_request_link}">{estimate_request_link}</a><br /><br />Saludos,<br /><span>{email_signature}</span>', '{companyname} | CRM', '', 1, 1, 0, id, 0);

    INSERT INTO crm_.tblemailtemplates
    (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    VALUES('estimate_request', 'estimate-request-received-to-user', 'spanish', 'Solicitud de Estimación Recibida (Enviado a Usuario)', 'Solicitud de Estimación Recibida', 'Hola,<br /><br /><strong>Hemos recibido tu solicitud.</strong><br /><br />Este correo es para informarte que hemos recibido tu solicitud y nos comunicaremos contigo lo antes posible con más información.<br /><br />Saludos,<br />{email_signature}', '{companyname} | CRM', '', 0, 0, 1, id, 0);

    -- INSERT INTO crm_.tblemailtemplates
    -- (`type`, slug, `language`, name, subject, message, fromname, fromemail, plaintext, active, `order`, companyid, isadmin)
    -- VALUES('staff', 'email-confirmation', 'spanish', 'Nuevo Contacto Registrado (Email de Bienvenida)', 'Confirma tu dirección de correo electrónico', '', '{companyname} | CRM', NULL, '', 1, 0, 1, 0, 1);


END
