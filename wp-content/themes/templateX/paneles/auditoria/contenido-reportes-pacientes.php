<?php 
global $wpdb;


?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
    <h1>Pacientes</h1>
    <div class="col-md-12">  
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <td>ID</td>
                <td>Nombre</td>
                <td>Apellido</td>
                <td>DPI</td>
                <td>Dirección</td>
                <td>Correo</td>
                <td>Celular</td>
            </tr>
        </thead>
        <tbody>
        <?php 
             $tablasPaciente=$wpdb->prefix.'atulado_pacientes';
             $pacientes=$wpdb->get_results("SELECT * FROM $tablasPaciente  ORDER BY id ASC");
            foreach ($pacientes as $paciente) {
        ?>
            <tr>
                <td><?php echo $paciente->id; ?></td>
                <td><?php echo $paciente->nombre; ?></td>
                <td><?php echo $paciente->apellido; ?></td>
                <td><?php echo $paciente->numero_documento; ?></td>
                <td><?php echo $paciente->direccion; ?></td>
                <td><?php echo $paciente->correo; ?></td>
                <td><?php echo $paciente->celular; ?></td>
            </tr>
            <?php 
                }
            ?> 
        </tbody>
        <tfoot>
            <tr>
                <td>ID</td>
                <td>Nombre</td>
                <td>Apellido</td>
                <td>DPI</td>
                <td>Dirección</td>
                <td>Correo</td>
                <td>Celular</td>
            </tr>
        </tfoot>
    </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
    
    <script>
    $(document).ready(function() {
        $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
    } );
    </script>