 <?php 
 
        $consulta = "INSERT INTO `tblnotificaciones` 
        (`date`, `staff`, `description`, `link`) 
        VALUES ('".$_GET["date"]."', 
                '".$_GET["creator"]."', 
                'Recordatorio ". substr(strval($_GET["date"]),0,-3)." ".$_GET["description"]." <span onmouseover=\"init_lead(".$_GET["rel_id"]."); return false;\" class=\"text-has-action\">Ver cliente</span>',
                '".$_GET["link"]."');";

        $this->db->query(preg_replace("[\n|\r|\n\r]", "", $consulta));

             