$(document).ready(function() {
    var user_id, opcion;
    opcion = 4;
        
    tablaUsuarios = $('#tablaUsuarios').DataTable({  
        "ajax":{            
            "url": "bd/crud.php", 
            "method": 'POST', //usamos el metodo POST
            "data":{opcion:opcion}, //enviamos opcion 4 para que haga un SELECT
            "dataSrc":""
        },
        "columns":[
            {"data": "user_id"},
            {"data": "cat"},
            {"data": "grado"},
            {"data": "blqa"},
            {"data": "gpo"}, 
            {"data": "linea"}, 
            {"data": "nest"},
            {"data": "cdcu"},
            {"data": "tip"},
            {"data": "cre"},
            {"data": "prog"},
            {"data": "ncu"},
            {"data": "ap"}, 
            {"data": "hi"},
            {"data": "hf"},
            {"data": "nombre"}, 
            {"data": "fop"},
            {"data": "nop"},
            {"data": "doc"}, 
            {"data": "niv"},
            {"data": "dir"},
            {"data": "tel"}, 
            {"data": "nh"},
            {"data": "docen"},
            {"data": "val"}, 
            {"data": "ncon"}, 
            {"data": "vig"}, 
            {"data": "se"}, 
            {"data": "estado"}, 
            {"data": "pro"}, 
    
            
            {"defaultContent": "<div class='text-center'><div class='btn-group'><button class='btn btn-primary btn-sm btnEditar'><i class='material-icons'>edit</i></button><button class='btn btn-danger btn-sm btnBorrar'><i class='material-icons'>delete</i></button></div></div>"}
        ]
    });     
    
    var fila; //captura la fila, para editar o eliminar
    //submit para el Alta y Actualización
    $('#formUsuarios').submit(function(e){                         
        e.preventDefault(); //evita el comportambiento normal del submit, es decir, recarga total de la página
        cat = $.trim($('#cat').val());    
        grado = $.trim($('#grado').val()); 
        blqa = $.trim($('#blqa').val()); 
        gpo = $.trim($('#gpo').val());    
        linea = $.trim($('#linea').val());     
        nest = $.trim($('#nest').val());          
        cdcu  = $.trim($('#cdcu ').val()); 
        tip = $.trim($('#tip').val()); 
        cre = $.trim($('#cre').val());      
        prog = $.trim($('#prog').val());
        ncu = $.trim($('#ncu').val());
        ap = $.trim($('#ap').val()); 
        hi = $.trim($('#hi').val()); 
        hf = $.trim($('#hf').val()); 
        nombre = $.trim($('#nombre').val());  
        fop = $.trim($('#fop').val());
        nop = $.trim($('#nop').val());
        doc = $.trim($('#doc').val()); 
        niv = $.trim($('#niv').val()); 
        dir = $.trim($('#dir').val()); 
        tel = $.trim($('#tel').val());  
        nh = $.trim($('#nh').val()); 
        docen = $.trim($('#docen').val()); 
        val = $.trim($('#val').val());  
        ncon = $.trim($('#ncon').val()); 
        vig = $.trim($('#vig').val());  
        se = $.trim($('#se').val());  
        estado = $.trim($('#estado').val()); 
        pro = $.trim($('#pro').val());  
      
       
            $.ajax({
              url: "bd/crud.php",
              type: "POST",
              datatype:"json",    
              data:  {user_id:user_id, cat:cat, grado:grado, blqa:blqa, gpo:gpo, linea:linea, nest:nest, cdcu:cdcu, tip:tip, cre:cre, prog:prog, ncu:ncu, ap:ap, hi:hi, hf:hf, nombre:nombre, fop:fop, nop:nop, doc:doc, niv:niv, dir:dir, tel:tel, nh:nh, docen:docen, val:val, ncon:ncon, vig:vig, se:se, estado:estado, pro:pro  ,opcion:opcion},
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
        user_id = parseInt(fila.find('td:eq(0)').text()); //capturo el ID		            
        cat = fila.find('td:eq(1)').text();
        grado = fila.find('td:eq(2)').text();
        blqa = fila.find('td:eq(3)').text();
        gpo = fila.find('td:eq(4)').text();  
        linea = fila.find('td:eq(5)').text(); 
        nest = fila.find('td:eq(6)').text(); 
        cdcu = fila.find('td:eq(7)').text();
        tip = fila.find('td:eq(8)').text();
        cre = fila.find('td:eq(9)').text(); 
        prog = fila.find('td:eq(10)').text();
        ncu = fila.find('td:eq(11)').text();
        ap = fila.find('td:eq(12)').text(); 
        hi = fila.find('td:eq(13)').text(); 
        hf = fila.find('td:eq(14)').text(); 
        nombre = fila.find('td:eq(15)').text(); 
        fop = fila.find('td:eq(16)').text();
        nop = fila.find('td:eq(17)').text();
        doc = fila.find('td:eq(18)').text(); 
        niv = fila.find('td:eq(19)').text();
        dir = fila.find('td:eq(20)').text();
        tel = fila.find('td:eq(21)').text(); 
        nh = fila.find('td:eq(22)').text();
        docen = fila.find('td:eq(23)').text();
        val = fila.find('td:eq(24)').text(); 
        ncon = fila.find('td:eq(25)').text();
        vig = fila.find('td:eq(26)').text();
        se = fila.find('td:eq(27)').text(); 
        estado = fila.find('td:eq(28)').text();
        pro = fila.find('td:eq(29)').text();
    
       
        $("#cat").val(cat);
        $("#grado").val(grado);
        $("#blqa").val(blqa);
        $("#gpo").val(gpo);
        $("#linea").val(linea);
        $("#nest").val(nest);
        $("#cdcu").val(cdcu);
        $("#tip").val(tip);
        $("#cre").val(cre);
        $("#prog").val(prog);
        $("#ncu").val(ncu);
        $("#ap").val(ap); 
        $("#hi").val(hi);
        $("#hf").val(hf);
        $("#nombre").val(nombre); 
        $("#fop").val(fop);
        $("#nop").val(nop);
        $("#doc").val(doc); 
        $("#niv").val(niv);
        $("#dir").val(dir);
        $("#tel").val(tel); 
        $("#nh").val(nh);
        $("#docen").val(docen);
        $("#val").val(val); 
        $("#ncon").val(ncon);
        $("#vig").val(vig);  
        $("#se").val(se); 
        $("#estado").val(estado);
        $("#pro").val(pro);  
    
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
              url: "bd/crud.php",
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