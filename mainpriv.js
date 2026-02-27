$(document).ready(function() {
    var user_id, opcion;
    opcion = 4;
        
    tablaUsuarios = $('#tablaUsuarios').DataTable({  
        "ajax":{            
            "url": "bdpriv/crud.php", 
            "method": 'POST', //usamos el metodo POST
            "data":{opcion:opcion}, //enviamos opcion 4 para que haga un SELECT
            "dataSrc":""
        },
        "columns":[
            {"data": "id"},
            {"data": "usuario"},
            {"data": "password"},
            {"data": "nombre"},
            {"data": "correo"}, 
            {"data": "last_session"}, 
            {"data": "activacion"},
            {"data": "token"},
            {"data": "token_password"},
            {"data": "password_request"},
            {"data": "id_tipo"},
          
    
            
            {"defaultContent": "<div class='text-center'><div class='btn-group'><button class='btn btn-primary btn-sm btnEditar'><i class='material-icons'>edit</i></button><button class='btn btn-danger btn-sm btnBorrar'><i class='material-icons'>delete</i></button></div></div>"}
        ]
    });     
    
    var fila; //captura la fila, para editar o eliminar
    //submit para el Alta y Actualización
    $('#formUsuarios').submit(function(e){                         
        e.preventDefault(); //evita el comportambiento normal del submit, es decir, recarga total de la página
        usuario = $.trim($('#usuario').val());    
        password = $.trim($('#password').val()); 
        nombre = $.trim($('#nombre').val()); 
        correo = $.trim($('#correo').val());    
        last_session = $.trim($('#last_session').val());     
        activacion = $.trim($('#activacion').val());          
        token  = $.trim($('#token').val()); 
        token_password = $.trim($('#token_password').val()); 
        password_request = $.trim($('#password_request').val());      
        id_tipo = $.trim($('#id_tipo').val());
        
      
       
            $.ajax({
              url: "bdpriv/crud.php",
              type: "POST",
              datatype:"json",    
              data:  {id:id, usuario:usuario, password:password, nombre:nombre, correo:correo, last_session:last_session, activacion:activacion, token:token, token_password:token_password, password_request:password_request, id_tipo:id_tipo  ,opcion:opcion},
              success: function(data) {
                tablaUsuarios.ajax.reload(null, false);
               }
            });			        
        $('#modalCRUD').modal('hide');											     			
    });
            
     
    
    //para limpiar los campos antes de dar de Alta una Persona
    $("#btnNuevo").click(function(){
        opcion = 1; //alta           
        user_id=null;
        $("#formUsuarios").trigger("reset");
        $(".modal-header").css( "background-color", "#17a2b8");
        $(".modal-header").css( "color", "white" );
        $(".modal-title").text("Alta de Usuario");
        $('#modalCRUD').modal('show');	    
    });
    
    //Editar        
    $(document).on("click", ".btnEditar", function(){		        
        opcion = 2;//editar
        fila = $(this).closest("tr");	        
        id = parseInt(fila.find('td:eq(0)').text()); //capturo el ID		            
        usuario = fila.find('td:eq(1)').text();
        password = fila.find('td:eq(2)').text();
        nombre = fila.find('td:eq(3)').text();
        correo = fila.find('td:eq(4)').text();  
        last_session = fila.find('td:eq(5)').text(); 
        activacion = fila.find('td:eq(6)').text(); 
        token = fila.find('td:eq(7)').text();
        token_password = fila.find('td:eq(8)').text();
        password_request = fila.find('td:eq(9)').text(); 
        id_tipo = fila.find('td:eq(10)').text();
      
    
       
        $("#usuario").val(usuario);
        $("#password").val(password);
        $("#nombre").val(nombre);
        $("#correo").val(correo);
        $("#last_session").val(last_session);
        $("#activacion").val(activacion);
        $("#token").val(token);
        $("#token_password").val(token_password);
        $("#password_request").val(password_request);
        $("#id_tipo").val(id_tipo);
        
    
        $(".modal-header").css("background-color", "#007bff");
        $(".modal-header").css("color", "white" );
        $(".modal-title").text("Editar Usuario");		
        $('#modalCRUD').modal('show');		   
    });
    
    //Borrar
    $(document).on("click", ".btnBorrar", function(){
        fila = $(this);           
        user_id = parseInt($(this).closest('tr').find('td:eq(0)').text()) ;		
        opcion = 3; //eliminar        
        var respuesta = confirm("¿Está seguro de borrar el registro "+user_id+"?");                
        if (respuesta) {            
            $.ajax({
              url: "bdpriv/crud.php",
              type: "POST",
              datatype:"json",    
              data:  {opcion:opcion, user_id:user_id},    
              success: function() {
                  tablaUsuarios.row(fila.parents('tr')).remove().draw();                  
               }
            });	
        }
     });
         
    });    