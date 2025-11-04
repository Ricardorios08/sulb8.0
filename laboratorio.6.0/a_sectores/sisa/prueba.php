<!DOCTYPE html>
   <html lang="es">
    <head>
    <meta charset="UTF-8" />
<title>pasar valores con ajax</title>
// Aquí esta la referencia a jquery
<script src="//code.jquery.com/jquery-1.11.2.min.js"></script>
<script>
$(document).on('ready',function(){

  $('#estado').on('change',function(){
    var url = "buscar2.php";                                      

    $.ajax({                        
       type: "POST",                 
       url: url,                    
       data: $("#formulario").serialize(),
       success: function(data)            
       {
         $('#resp').html(data);           
       }
     });
  });
});
</script>
</head>
 <body>
   <form method="post" id="formulario">
    <select name="estado" id="estado" >
      <option value="">Seleccionar</option>
      <option value="Cerrado">Cerrado</option>
      <option value="Asignado">Asignado</option>
      <option value="En Curso">En Curso</option>
 </select>
    <input type="button" id="btn-ingresar" value="Ingresar" />
</form>

<div id="resp"></div>
</body>
</html>