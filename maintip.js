$(document).ready(function() {
var user_id, opcion;
opcion = 4;
    
tablaUsuarios = $('#tablaUsuarios').DataTable({  
    "ajax":{            
        "url": "bdtip/crud.php", 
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
        {"data": "ncu"},
        {"data": "cre"},
        {"data": "docen"},
        {"data": "tip"},
        {"data": "ap"}, 
        {"data": "niv"},
        {"data": "doc"},
        {"data": "nombre"}, 
        {"data": "dir"},
        {"data": "pro"},
        {"data": "tel"}, 
        {"data": "se"},
        {"data": "hi"},
        {"data": "hf"}, 
        {"data": "nh"},
        {"data": "val"},
        {"data": "fop"}, 
        {"data": "nop"}, 
        {"data": "ncon"}, 
        {"data": "vig"}, 
        {"data": "prog"}, 
        {"data": "estado"}, 
        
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
    ncu = $.trim($('#ncu').val()); 
    cre = $.trim($('#cre').val());      
    docen = $.trim($('#docen').val());
    tip = $.trim($('#tip').val());
    ap = $.trim($('#ap').val()); 
    niv = $.trim($('#niv').val()); 
    doc = $.trim($('#doc').val()); 
    nombre = $.trim($('#nombre').val());  
    dir = $.trim($('#dir').val());
    pro = $.trim($('#pro').val());
    tel = $.trim($('#tel').val()); 
    se = $.trim($('#se').val()); 
    hi = $.trim($('#hi').val()); 
    hf = $.trim($('#hf').val());  
    nh = $.trim($('#nh').val()); 
    val = $.trim($('#val').val()); 
    fop = $.trim($('#fop').val());  
    nop = $.trim($('#nop').val()); 
    ncon = $.trim($('#ncon').val());  
    vig = $.trim($('#vig').val());   
    prog = $.trim($('#prog').val());
    estado = $.trim($('#estado').val());
   
        $.ajax({
          url: "bdtip/crud.php",
          type: "POST",
          datatype:"json",    
          data:  {user_id:user_id, cat:cat, grado:grado, blqa:blqa, gpo:gpo, linea:linea, nest:nest, cdcu:cdcu, ncu:ncu, cre:cre, docen:docen, tip:tip, ap:ap, niv:niv, doc:doc, nombre:nombre, dir:dir, pro:pro, tel:tel, se:se, hi:hi, hf:hf, nh:nh, val:val, fop:fop, nop:nop, ncon:ncon, vig:vig, prog:prog, estado:estado  ,opcion:opcion},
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
    ncu = fila.find('td:eq(8)').text();
    cre = fila.find('td:eq(9)').text(); 
    docen = fila.find('td:eq(10)').text();
    tip = fila.find('td:eq(11)').text();
    ap = fila.find('td:eq(12)').text(); 
    niv = fila.find('td:eq(13)').text(); 
    doc = fila.find('td:eq(14)').text(); 
    nombre = fila.find('td:eq(15)').text(); 
    dir = fila.find('td:eq(16)').text();
    pro = fila.find('td:eq(17)').text();
    tel = fila.find('td:eq(18)').text(); 
    se = fila.find('td:eq(19)').text();
    hi = fila.find('td:eq(20)').text();
    hf = fila.find('td:eq(21)').text(); 
    nh = fila.find('td:eq(22)').text();
    val = fila.find('td:eq(23)').text();
    fop = fila.find('td:eq(24)').text(); 
    nop = fila.find('td:eq(25)').text();
    ncon = fila.find('td:eq(26)').text();
    vig = fila.find('td:eq(27)').text(); 
    prog = fila.find('td:eq(28)').text(); 
    estado = fila.find('td:eq(29)').text();
   
    $("#cat").val(cat);
    $("#grado").val(grado);
    $("#blqa").val(blqa);
    $("#gpo").val(gpo);
    $("#linea").val(linea);
    $("#nest").val(nest);
    $("#cdcu").val(cdcu);
    $("#ncu").val(ncu);
    $("#cre").val(cre);
    $("#docen").val(docen);
    $("#tip").val(tip);
    $("#ap").val(ap); 
    $("#niv").val(niv);
    $("#doc").val(doc);
    $("#nombre").val(nombre); 
    $("#dir").val(dir);
    $("#pro").val(pro);
    $("#tel").val(tel); 
    $("#se").val(se);
    $("#hi").val(hi);
    $("#hf").val(hf); 
    $("#nh").val(nh);
    $("#val").val(val);
    $("#fop").val(fop); 
    $("#nop").val(nop);
    $("#ncon").val(ncon);  
    $("#vig").val(vig); 
    $("#prog").val(prog);
    $("#estado").val(estado);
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
          url: "bdtip/crud.php",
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