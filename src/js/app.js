let paso = 1;
const pasoInicial = 1;
const pasoFinal = 3;

const cita = {
    id:'',
    nombre: '',
    fecha:'',
    hora:'',
    servicios: []
}

document.addEventListener('DOMContentLoaded', function(){
    iniciarApp();
});

function iniciarApp(){
    mostrarSeccion(); // se usa para poder de manera manual seleccionar el paso 1, con la global paso
    tabs(); // cambia la sesion cuando se presione los tabs
    botonesPaginador(); //agrega o quita los botones del paginador
    paginaSiguiente();
    paginaAnterior();

    consultarAPI(); //consulta la API en el backend de php
    
    idCliente();
    nombreCliente(); // añade el nombre del cliente al objeto cita
    seleccionarFecha(); // añade la fecha de la cita en el objeto
    seleccionarHora(); // añade la hora de la cita en el objeto

    mostrarResumen(); // muestra el resumen de la cita

}

function mostrarSeccion(){

    // ocultar la sección que tenga la clase de mostrar
    const seccionAnterior = document.querySelector('.mostrar')
    if(seccionAnterior){
        seccionAnterior.classList.remove('mostrar'); // quitamos la clase mostrar
    }


    //seleccionar la seccion con el paso
    const pasoSelector = `#paso-${paso}`;
    const seccion = document.querySelector(pasoSelector);
    seccion.classList.add('mostrar'); //classList es una propiedad de los elementos del DOM que te permite acceder y manipular las clases CSS que tiene ese elemento de una forma sencilla

    //quita la clase actual al tab anterior
    const tabAnterior = document.querySelector(".actual");
    if(tabAnterior){
        tabAnterior.classList.remove("actual");
    }

    // resalta el tab actual
    const tab = document.querySelector(`[data-paso="${paso}"]`); // aqui consultamos con el parametro html data que es el personalizado
    tab.classList.add("actual");

}

function tabs() {
    const botones = document.querySelectorAll('.tabs button'); // no se puede agregar un addeventlistener a una coleccion, solo debe de ser a un elemento
    
    botones.forEach( boton => {
        boton.addEventListener('click', function(e){ //le pasamos a la funcion el evento y esta me trae mucha informacion
            paso = parseInt(parseInt(e.target.dataset.paso));
            mostrarSeccion();
            botonesPaginador(); // se llama de nuevo porque necesitamos que se use la funcion cada ves que se oprime un boton, osea cada ves que se escuche un evento

        });
    })
}

function botonesPaginador(){
    const paginaSiguiente = document.querySelector("#siguiente");
    const paginaAnterior = document.querySelector("#anterior");

    if(paso ===1){
        paginaSiguiente.classList.remove('ocultar');
        paginaAnterior.classList.add('ocultar');
    }else if (paso === 3){
        paginaAnterior.classList.remove('ocultar');
        paginaSiguiente.classList.add('ocultar');
        mostrarResumen() // aqui se vuelve a llamar ya sea que usen los paginadores o los botones, por que cuando usan los botones se llama a la funcion de botonesPaginador() siempre 
    }else{
        paginaAnterior.classList.remove('ocultar');
        paginaSiguiente.classList.remove('ocultar');
    }

    mostrarSeccion()
}

function paginaSiguiente(){
    
    const paginaSiguiente = document.querySelector('#siguiente'); // seleccionamos el boton
    paginaSiguiente.addEventListener('click',function() { // le agrgamos un evento
        if(paso >= pasoFinal) return;
        paso++; // sumamos 1 en 1
        botonesPaginador();
    })
}

function paginaAnterior(){
    const paginaAnterior = document.querySelector('#anterior');
    paginaAnterior.addEventListener('click',function() {
        if(paso <= pasoInicial) return;
        paso--; // restamos 1 en 1

        botonesPaginador();
    })
}

async function consultarAPI(){
    // con una funcion asincrona puede seguir ejecutandose las funciones aunque la funcion que esta presente no se haya cargado
    try {
        const url = `${location.origin}/api/servicios`
        const resultado = await fetch(url); // fetch es la funcion que me permite consumir una api,  se le pone await por que necesito esperar a que cargue el json, pero quiero seguir ejecutando otras cosas mientras funciona pero en cuanto a la funcion no ejecuta mas lineas hasta el que el await es completado
        const servicios = await resultado.json()
        mostrarServicios(servicios);
    
    } catch (error) {
        console.log(error);
    }
}


function mostrarServicios(servicios) {
    servicios.forEach( servicio => {
        const {id, nombre, precio} = servicio; // esto es destructuring significa que servicio (que es un objeto), extrae las propiedades id, nombre y precio y crea variables con esos mismos nombres.
        
        // creando un elemento html para el nombre
        const nombreServicio = document.createElement('P'); // se crea un elemento html
        nombreServicio.classList.add('nombre-servicio'); // le agregamos una clase
        nombreServicio.textContent = nombre;

        // creando un elemento html para el precio
        const precioServicio = document.createElement('P'); // se crea un elemento html
        precioServicio.classList.add('precio-servicio'); // le agregamos una clase
        precioServicio.textContent = `$ ${precio}`;

        // creando un contenedor para posicionar los datos
        const servicioDiv = document.createElement('DIV');
        servicioDiv.classList.add('servicio');
        servicioDiv.dataset.idServicio = id; // se crea un atributo data al html este atributo es el atributo personalizado
        servicioDiv.onclick = function() {
            seleccionarServicio(servicio) // este callback me permite enviar el servicio al cual esta recorriendo, y no envia todo el servicio
        }; // aqui cuando le den click a este elemento div mandamos a llamar una funcion, ese onclick es un scripting


        //mostarr en pantalla
        servicioDiv.appendChild(nombreServicio); //osea el div que es servicioDiv vamos a dejar como hijo el elemnto html nombreServicio
        servicioDiv.appendChild(precioServicio);

        document.querySelector('#servicios').appendChild(servicioDiv); // en este caso seleccionamos el div con id #servicios y ponemos como hijo el servicioDiv
    })
}

function seleccionarServicio(servicio){

    const { id } = servicio; // extraemos el id del objeto que se envia, lo mismo que decir const id = servicio.id;
    const {servicios} = cita; //  es lo mismo que decir const servicios = cita.servicios; la idea es guardar lo que tiene cita en un nuevo arreglo
    
    // Identificar el elemento al que se le da click
    const divServicio = document.querySelector(`[data-id-servicio="${id}"]`)

    console.log(servicio);

    // comprobar si un servicio ya fue agregado o quitarlo
    if( servicios.some( agregado => agregado.id === id)){ // some me permite iterar en todo el arreglo y gracias al arrow function verifica si el elemento que esta iterando en su propiedad id es = al id que se selecciono o el que se trae
        //si ya esta agregado el elemento, quiere decir que la persona desea borrar
        cita.servicios = servicios.filter(agregado => agregado.id !== id); // filter crea un nuevo array con todos los elementos que cumplen una condición específica
        divServicio.classList.remove('seleccionado');

    }else{
        // si no esta agregado es por que la persona desea agregarlo
        cita.servicios = [...servicios, servicio]; // Spread operator (...): copia todos los elementos del array servicios., aqui guardamos lo que actualmente tiene el arreglo gracias al destructuring (...servicios) y le agregamos lo que se envia en servicios
        divServicio.classList.add('seleccionado');
    }
}

function idCliente() {
    cita.id = document.querySelector('#id').value; // tomamos el valor del id el cual ya esta en la ista index y como le pusimos un id lo leemos y ese valor lo pasamos al arreglo asoicativo en su elemento id
}

function nombreCliente() {
    // esta funcion me permite agregar al objeto (diccionario) el valor del nombre que provienen del formulario del paso 2

    cita.nombre = document.querySelector('#nombre').value; //traemos el valor que ya esta en el formulario
}

function seleccionarFecha() {
    const inputFecha =document.querySelector('#fecha');
    inputFecha.addEventListener('input', function(e) { // colocamos este evento cuando el ususario ingresa un input al formaulario con la clase #fecha
        
        const dia = new Date(e.target.value).getUTCDay(); // getUTCDate me permite ver que numero del dia de la semana es la fecha que se le envia, empezando con el domingo que es = 0
        console.log(dia);

        if([6,0].includes(dia)){ // includes es un metodo que me permite ver si un valor esta en un arreglo
            e.target.value = ""
            mostrarAlerta("Fines de semana no permitidos", "error", "#paso-2 P");
        }else{
            cita.fecha = e.target.value;
        }
    })
}

function seleccionarHora(){
    const inputHora = document.querySelector('#hora');
    inputHora.addEventListener('input',function (e){
        console.log

        const horaCita = e.target.value;
        const hora = horaCita.split(":")[0]; // con split separamos una cadena se string y devuelve un arreglo con la separacion
        if(hora < 10 || hora >18){
            mostrarAlerta("Esta hora no esta disponible", "error", "#paso-2 P");
        }else{
            cita.hora = e.target.value;
            console.log(cita);
        }
    })   
}

function mostrarAlerta(mensaje, tipo, elemento, desaparece=true ) {

    // previene que se genere mas de una alerta
    const alertaPrevia = document.querySelector('.alerta');
    if(alertaPrevia){
        alertaPrevia.remove;
    }; // si hay una alerta la removemos para poder crear mas 


    // Scripting para crear la alerta
    const alerta = document.createElement('DIV');
    alerta.textContent = mensaje;
    alerta.classList.add('alerta');
    alerta.classList.add(tipo);
    
    //Mostrar alerta
    const referencia = document.querySelector(elemento);
    referencia.appendChild(alerta)

    if(desaparece){
        setTimeout(() => {
            alerta.remove() // eliminamos todo el nodo, por eso no usamos classList.remove por que eso es para eliminar la clase, queremos eliminar es el div 
        }, 3000);
    }
}

function  mostrarResumen(){
    const resumen = document.querySelector(".contenido-resumen");
    
    // limpiar el contenido de resumen
    while(resumen.firstChild){ // resumen.firstChild devuelve el primer nodo hijo del elemento resumen
        resumen.removeChild(resumen.firstChild);
    }

    
    if(Object.values(cita).includes('') || cita.servicios.length === 0) { // objecto.values trae un array del objeto que se le pase
        mostrarAlerta("Faltan datos de servicios, Fecha u Hora", "error", ".contenido-resumen", false);
        return; // este return detiene la ejecucion del codigo
    }

    // Formatear el div del resumen
    const {nombre, fecha, hora, servicios} = cita;


    //Heading para servicios en resumen de servicios
    const headingServicios = document.createElement('h3');
    headingServicios.textContent = "Contenido de servicios";
    resumen.appendChild(headingServicios);

    // iterando y mostrando los servicios que se guardaron en el arreglo
    servicios.forEach(servicio => {
        const {id, precio, nombre} = servicio;

        const contenedorServicio = document.createElement('DIV');
        contenedorServicio.classList.add('contenedor-servicio');
        
        const textoServicio = document.createElement('P');
        textoServicio.textContent = nombre;

        const precioServicio = document.createElement('P');
        precioServicio.innerHTML = `<span>Precio:</span> $${precio}`

        // mostrar los elemntos al div
        contenedorServicio.appendChild(textoServicio);
        contenedorServicio.appendChild(precioServicio);

        resumen.appendChild(contenedorServicio); 

    })

    //Heading para datos de cita en resumen
    const headinCita = document.createElement('h3');
    headinCita.textContent = "Datos de la cita";
    resumen.appendChild(headinCita);


    const nombreCliente = document.createElement('P');
    nombreCliente.innerHTML = `<span>Nombre:</span> ${nombre}`;

    // formatearla fecha en español
    const fechaObj = new Date(fecha);
    const mes =  fechaObj.getMonth();
    const dia = fechaObj.getDate() + 2; // se suma ya que cuando se llama a un objeto date crea un desfase de 1 dia
    const year = fechaObj.getFullYear();


    const fechaUTC = new Date(Date.UTC(year, mes, dia)); // cada ves que se usa un objeto DATE se crea un desfase de un dia, aqui se usa 2 veces entonces tiene un defase de 2 dias

    const opciones = {weekday: 'long', year: 'numeric', month:'long', day:'numeric'}
    const fechaFormateada = fechaUTC.toLocaleDateString("es-CO",opciones ) // regresa una fecha formateada con un idioma especifico
                                                                           // esta clase no modifica el dato original, y no se debe de modificar nunca

    const fechaCita = document.createElement('P');
    fechaCita.innerHTML = `<span>Fecha:</span> ${fecha}`;

    const horaCita = document.createElement('P');
    horaCita.innerHTML = `<span>Hora:</span> ${hora} Horas`; // innerhtml lo que me permite es poner dentro de la etiqueta que se eligio el contenido que deseo

    // boton para crear una cita
    const botonReservar = document.createElement('BUTTON');
    botonReservar.classList.add('boton');
    botonReservar.textContent ='reservar cita';
    botonReservar.onclick = reservarCita; // no se le pone () por que manda a llamar la funcion y para mandarle con argumentos debemos de crear un callback.

    //mostrando datos generales de fecha, hora y nombre del cliente
    resumen.appendChild(nombreCliente);
    resumen.appendChild(fechaCita);
    resumen.appendChild(horaCita);

    resumen.appendChild(botonReservar);
}

async function reservarCita(){
    // esta funcion me permite comunicarme con el servidor php para enviar datos de js a php

    const {nombre, fecha, hora, servicios, id } = cita;

    const idServicios = servicios.map(servicio => servicio.id); // este recorre todo el arreglo y me trae otrro arreglo con solo los id


    const datos = new FormData(); // form data es el submit pero de JS, lo que se coloque en este objeto es lo que se puede subir a por ejemplo a una base de datos
    datos.append('usuarioId', id);
    datos.append('fecha', fecha); 
    datos.append('hora', hora);
    datos.append('servicios', idServicios);

    // console.log([...datos]) // de esta manera podemos ver lo que tiene el objeto, ya que de por si solo llamando al objeto no es posible.


    try {
            //peticion hacia la API
            const url = `${location.origin}/api/citas`;

            const respuesta = await fetch(url, { // se hace una peticion http al servidor (llamar a la API) mediante el metodo post y como debemos esperar la rewpesuta debemos de poner await, para resumir fetch envía la petición.
                method:'POST', // Le decimos que llame a la api mediante el metodo post 
                body: datos //y el body me permite enviar datos al cuerpo de la peticion http
            });

            const resultado = await respuesta.json(); // Esperamos la respuesta del servidor

            if(resultado.resultado){
                Swal.fire({
                icon: "success",
                title: "Cita creada",
                text: "Tu cita fue creada correctamente",
                button: "Ok"
                }).then(() => {
                    setTimeout(() => {
                        window.location.reload();
                    }, 3000);
                });
            }
             console.log(resultado);
    } catch (error) {
                Swal.fire({
                icon: "error",
                title: "Error",
                text: "THubo un error al guardar la cita",
                button: "Ok"
                })
    }


}