
<form id="frmActualizaDatosPersonales" method="POST" onsubmit="return actualizarDatosPersonales()">
   
<div class="modal fade" id="modalActualizarDatosPersonales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Actualizar datos personales</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <label for="pagernoInicio">Apellido paterno</label>
        <input type="text" class="form-control" id="" name="">
        <label for="maternoInicio">Apellido materno</label>
        <input type="text" class="form-control" id="" name="">
        <label for="nombreInicio">Nombre</label>
        <input type="text" class="form-control" id="" name="">
        <label for="telefonoInicio">Telefono</label>
        <input type="text" class="form-control" id="" name="">
        <label for="correoInicio">Correo</label>
        <input type="email" class="form-control" id="" name="">
        <label for="fechanacimiento">Fecha de nacimiento</label>
        <input type="date" class="form-control" id="" name="">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button class="btn btn-warning">Actualizar</button>
      </div>
    </div>
  </div>
</div>
</form>