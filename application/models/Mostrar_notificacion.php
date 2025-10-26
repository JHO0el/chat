 <?php 
 
    //LISTAR LAS NOTIFICACIONES DEL DIA
    $consulta = "SELECT id,date,staff,description,link, TIMEDIFF(date,DATE_ADD(now(),interval 2 hour)) AS notificar_en,enviada FROM tblnotificaciones 
    WHERE enviada=0 AND staff='".get_staff_user_id()."';";
    $querynotificacion = $this->db->query(preg_replace("[\n|\r|\n\r]", "", $consulta));
    foreach ($querynotificacion->result() as $row)
    {
        $notificaciones_pendientes[]=$row;
    }
    $i = 1;
   // while($i == 1){
    foreach ($notificaciones_pendientes as $fila){
        $notificar_en = idate('i', strtotime($fila->notificar_en));
        //si es menos de 1 min mostrar la notificacion
            if(intval($notificar_en) < 1 and $fila->enviada==0){
        
                $consulta2 =  mostrar($row->id,$row->description,$row->staff,$row->link);
                $this->db->query(preg_replace("[\n|\r|\n\r]", "", $consulta2));
                $fila->enviada=1;
            }
            
        }
        foreach ($notificaciones_pendientes as $fila){
            //salir del while si no hay notificaciones pendientes
            if($fila->enviada==0){
                //seguir dentro del while
                $i=1;
            }else{
                //salir
                $i=0;
            }  
        }
 //   }
   
   
//FUNCION DE MOSTRAR LA NOTIFICACION
    function mostrar($id,$descripcion,$staff,$link){
        try {
        //inicia notificacion
        $notifiedUsers = [];

        //se arregla la notificacion 
        $notified = add_notification([
            'description'     => $descripcion,
            'touserid'        => $staff,
            'fromcompany'     => 1,
            'fromuserid'      => 0,
            'link'            => $link,
            'additional_data' => 'notificado',
        ]);
        //------
        //--se envia la notifiacion
        array_push($notifiedUsers, get_staff_user_id());
        pusher_trigger_notification($notifiedUsers);

        } catch (Exception $e) {
                echo 'Caught exception: ',  $e->getMessage(), "\n";
        }
        //--------------
        $consulta2 = "UPDATE tblnotificaciones SET `enviada` = '1' WHERE (`id` = '".$id."');";
       
        return $consulta2;
    }
   




   
       