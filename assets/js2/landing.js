
$(document).ready(function() {
  var rememberedEmail = localStorage.getItem('rememberedEmail');
  if (rememberedEmail) {
      $('#email').val(rememberedEmail);
      $('#remember').prop('checked', true);
  }
});


const url = 'https://wa.me/59177807194?text=';
appValidateForm($('#register-form'), {
  companyName: 'required',
  companyPosition: 'required',
  companyIndustry: 'required',
  companyFirstname: 'required',
  companyLastname: 'required',
  companyEmail: 'required',
  companyPassword: {
    required: true,
  },
  companyPasswordr: {
    required: true,
  },
  companyPhonenumber: 'required',
}, manage_fetch_register);
appValidateForm($('#login-form'), {
  email: {
    required:false
  },
  password: {
    required:false
  },
}, manage_fetch_login);
function manage_fetch_register(){
event.preventDefault();
const isValid = true;
const token = $('input[name="csrf_token_name"]').val();
const email =  $('#companyEmail').val();
const password =  $('#companyPassword').val().trim();
const passwordr =  $('#companyPasswordr').val().trim();
var formData = {
      companyName: $('#companyName').val(),
      companyPosition: $('#companyPosition').val(),
      companyIndustry: $('#companyIndustry').val(),
      firstname: $('#companyFirstname').val(),
      lastname: $('#companyLastname').val(),
      email: $('#companyEmail').val(),
      phonenumber: $('#companyPhonenumber').val(),
      password: $('#companyPassword').val(),
      passwordr: $('#companyPasswordr').val(),
      csrf_token_name : token
};

if (email === '') {
  $('#result-message-register')
              .addClass('d-block alert-soft-danger')
              .removeClass('d-none')
              .html('<p style="margin-bottom:0px">El campo de email est�� vac��o</p>');
  isValid = false;
} else if (!validateEmail(email)) {
$('#result-message-register')
              .addClass('d-block alert-soft-danger')
              .removeClass('d-none')
              .html('<p style="margin-bottom:0px">El formato del email es incorrecto.</p>');
  isValid = false;
}

if (password !== passwordr) {
  $('#result-message-register')
          .addClass('d-block alert-soft-danger')
          .removeClass('d-none')
          .html('<p style="margin-bottom:0px">Las contrase�0�9as no coinciden.</p>');
  isValid = false;
}

if (password === '') {
$('#result-message-register')
                .addClass('d-block alert-soft-danger')
                .removeClass('d-none')
                .html('<p style="margin-bottom:0px">El campo de contrase�0�9a est�� vac��o</p>');
isValid = false;
} else if (password.length < 6) {

$('#result-message-register')
                .addClass('d-block alert-soft-danger')
                .removeClass('d-none')
                .html('<p style="margin-bottom:0px">La contrase�0�9a debe tener al menos 8 caracteres</p>');
isValid = false;
}


if (isValid) {
$('#register-form').find('button[type="submit"]').prop('disabled', true).find('span').text('Registrando...');
$.post(admin_url +'authentication/register_company', formData).done(function (response) {
      var data = JSON.parse(response);
      const color = data.success ? 'success' : 'danger';
      if(data.success){
        clearFormData();

        setTimeout(() => {
          $('#registerModal').modal('hide');
          $('#welcome-modal').modal('show');
        }, 1500);
        if(data.redirect){
          var redirectUrl = data.redirect.replace(/\\/g, '');
          window.location.href = redirectUrl;
        }
      }
      if(!data.success){
        $('#register-form').find('button[type="submit"]').prop('disabled', false).find('span').text('Registrarse');
        $('#result-message-register').addClass('d-block alert-soft-' + color );
        $('#result-message-register').removeClass('d-none');
        $('#result-message-register').html('<p style="margin-bottom:0px">'+data.message+'</p>');
      }

  }).fail(function (data) {
    alert_float('danger', data.responseText);
  });
}
}
function manage_fetch_login(){
event.preventDefault();
const token = $('input[name="csrf_token_name"]').val();

var email = $('#email').val();
var password = $('#password').val();
var remember = $('#remember').is(':checked');

var formData = {
    username: email,
    password: password,
    //remember: $('#remember').val(),
    csrf_token_name : token
};


if (remember) {
  localStorage.setItem('rememberedEmail', email);
} else {
  localStorage.removeItem('rememberedEmail');
}

var isValid = true;

if (email === '') {
    $('#result-message')
                .addClass('d-block alert-soft-danger')
                .removeClass('d-none')
                .html('<p style="margin-bottom:0px">El campo de email est�� vac��o</p>');
    isValid = false;
} else if (!validateEmail(email)) {
  $('#result-message')
                .addClass('d-block alert-soft-danger')
                .removeClass('d-none')
                .html('<p style="margin-bottom:0px">El formato del email es incorrecto.</p>');
    isValid = false;
}

if (password === '') {

  $('#result-message')
                  .addClass('d-block alert-soft-danger')
                  .removeClass('d-none')
                  .html('<p style="margin-bottom:0px">El campo de contrase�0�9a est�� vac��o</p>');
  isValid = false;
} else if (password.length < 6) {

  $('#result-message')
                  .addClass('d-block alert-soft-danger')
                  .removeClass('d-none')
                  .html('<p style="margin-bottom:0px">La contrase�0�9a debe tener al menos 8 caracteres</p>');
  isValid = false;
}

if (isValid) {
    var $form = $(this);
    $('#login-form').find('button[type="submit"]').prop('disabled', true).find('span').html('Iniciando sesi&oacute;n...');

    $.post(admin_url+'authentication/auth', formData).done(function (response) {
      const data = JSON.parse(response);
      const color = data.success ? 'success' : 'danger';
      if(data.success){
        if(data.redirect){
          var redirectUrl = data.redirect.replace(/\\/g, '');
          window.location.href = redirectUrl;
          return;
        }
      }
      else{
        $('#login-form').find('button[type="submit"]').prop('disabled', false).find('span').text('Iniciar sesi��n');
      }
      $('#result-message').addClass('d-block alert-soft-' + color );
      $('#result-message').removeClass('d-none' );
      $('#result-message').html('<p style="margin-bottom:0px">'+data.message+'</p>');
    }).fail(function (data) {
        alert_float('danger', data.responseText);
    });
}

}

function validateEmail(email) {
var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
return regex.test(email);
}

function automatic_login(){

$('#btn-automatic-login').prop('disabled', true).text('Ingresando...');
$.post(admin_url + 'authentication/auth', {data:''}).done(function (response) {
  const data = JSON.parse(response);
  if(data.success){
    if(data.redirect){
      var redirectUrl = data.redirect.replace(/\\/g, '');
      window.location.href = redirectUrl;
      return;
    }
  }
  else{
    $('#btn-automatic-login').prop('disabled', false).text('Ingresar');
  }
}).fail(function (data) {
    // alert_float('danger', data.responseText);
});
}
$(document).ready(function() {
  $('#email, #password').on('input', function() {
    validateInputs();
  });
  function validateInputs() {
    var username = $('#email').val().trim();
    var password = $('#password').val().trim();
    if (username === '' || password === '') {
      $('#login-form').find('button[type="submit"]').prop('disabled', true);
    } else {
      $('#login-form').find('button[type="submit"]').prop('disabled', false);
    }
  }
  $('#show-register').click(function() {
      $('#loginModal').modal('hide');
      setTimeout(function() {
          $('#registerModal').modal('show');
      }, 300);
  });
  $('#show-login').click(function() {
      $('#registerModal').modal('hide');
      setTimeout(function() {
          $('#loginModal').modal('show');
      }, 300);
  });
  $('#contactForm').on('submit', function(event) {
    event.preventDefault();
    var name = $('input[name="contact_name"]').val();
    var email = $('input[name="contact_email"]').val();
    var phone = $('input[name="contact_phone"]').val();
    var message = $('textarea[name="contact_message"]').val();
    var whatsappMessage = `Hola, mi nombre es ${name}, mi email es ${email}, mi tel��fono es ${phone} y tengo la siguiente consulta: ${message}`;
    var whatsappUrl = url + encodeURIComponent(whatsappMessage);
    window.open(whatsappUrl, '_blank');
  });
$('.request_demo').click(function() {
  var whatsappUrl = url + encodeURIComponent('Hola, solicito ver una demo del CRM.');
  window.open(whatsappUrl, '_blank');
});
AOS.init();
function initMap() {
    var myLatLng = {lat: 40.7128, lng: -74.0060};
    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 12,
        center: myLatLng
    });
    var marker = new google.maps.Marker({
        position: myLatLng,
        map: map,
        title: 'Hello World!'
    });
}
});
function buy_pack(plan){
  var whatsappUrl = url + encodeURIComponent(`Quiero comprar el plan ${plan}.`);
  window.open(whatsappUrl, '_blank');
}
function clearFormData() {
  $('#companyName').val('');
  $('#companyPosition').val('');
  $('#companyIndustry').val('');
  $('#companyFirstname').val('');
  $('#companyLastname').val('');
  $('#companyEmail').val('');
  $('#companyPhonenumber').val('');
  $('#companyPassword').val('');
  $('#companyPasswordr').val('');
}
