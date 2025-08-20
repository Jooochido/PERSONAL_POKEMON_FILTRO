<?php
    class Pokemon extends Conectar{

        public function get_pokemon($tipo,$nombre,$attack,$defense){
            $conectar= parent::conexion();
            parent::set_names();
            $sql="SELECT * FROM tm_pokemon WHERE est=1";

            if (isset($tipo)){
                $tipo = implode("','",$tipo);
                $sql.=" AND tipo IN ('".$tipo."')";
            }

            if (isset($nombre)){
                $sql.=" AND nombre LIKE ('%".$nombre."%')";
            }

            if (isset($attack)){
                $sql.=" AND attack BETWEEN 0 AND '".$attack."'";
            }

            if (isset($defense)){
                $sql.=" AND defense BETWEEN 0 AND '".$defense."'";
            }

            $sql=$conectar->prepare($sql);
            $sql->execute();
            return $resultado=$sql->fetchAll(pdo::FETCH_ASSOC);
        }

        public function get_tipo(){
            $conectar= parent::conexion();
            parent::set_names();
            $sql="SELECT DISTINCT tipo FROM tm_pokemon";
            $sql=$conectar->prepare($sql);
            $sql->execute();
            return $resultado=$sql->fetchAll(pdo::FETCH_ASSOC);
        }
    }
?>