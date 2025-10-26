
# Sistema base

En el sistema base se usan las hojas de estilo y scripts desde archivos que son
minificados (.min.css, .min.js) con la libreria GRUNT
```
- Bootstrap  v3.4
- DataTables 1.10.24
```

### Hojas de estilo y scripts

La base de projecto cuenta con 3 hojas de estilo importantes para el uso de los estilos en todo el sistema para el rol de ADMINISTRADOR se usan

    - assets\css\reset.css
    - assets\css\style.css
    - assets\builds\vendor-admin.js

- Hojas de estilo (CSS) Se encuentra en la carpeta `assets/css`
- Scripts especificos para el sistema se encuentra en la `carpeta assets/js`
- Plugins o librerias se encuentra en la carpeta `assets/plugins`

### Carga de archivos

Los archivos de estilos y scripts se cargan automaticamente desde: `application\helpers\assets_helper.php`
en diferentes metodos y son llamados desde: `application\views\admin\includes\head.php`
o
`application\views\admin\includes\scripts.php`
tanto para que se incluyan dentro dentro del header o al final del body en el caso de scripts.


Dentro de ```application\helpers\assets_helper.php``` existe la llamada a un archivo `assets/builds/vendor-admin.css`

En el se agrupan hojas de estilo de librerias, especialmente bootstrap y datatable que se usa como base de estilos para todo el sistema entre otros

```
Gruntfile.js

css_plugins: {
    src: [
        'assets/plugins/bootstrap/css/bootstrap.min.css',
        'assets/plugins/datatables/datatables.min.css',
        'assets/plugins/jquery-ui/jquery-ui.min.css',
        'assets/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css',
        'assets/plugins/dropzone/min/dropzone.min.css',
        'assets/plugins/bootstrap-select/css/bootstrap-select.min.css',
        'assets/plugins/bootstrap-select-ajax/css/ajax-bootstrap-select.min.css',
        'assets/plugins/tagsinput/css/jquery.tagit.css',
        'assets/plugins/tagsinput/css/tagit.ui-zendesk.css',
        'assets/plugins/datetimepicker/jquery.datetimepicker.min.css',
        'assets/plugins/font-awesome/css/font-awesome.min.css',
        'assets/plugins/lightbox/css/lightbox.min.css',
        'assets/plugins/internal/bootstrap-nav-tabs-scrollable/bootstrap-nav-tab-scrollable.css',
    ],
    dest: 'assets/builds/vendor-admin.css',
},

```


## Datatable

```application\views\admin\tables\```
se encuentra todo el manejo de datos
dentro del datatable de cada modulo, llamadas a base de datos  y modificacion de elementos html


```application\helpers\datatables_helper.php```
se encuentra toda la modificacion del Datatable, llamadas a base de datos
,botones y elementos html,

```assets\plugins\datatables\datatables.js```
contiene modificaciones de configuracion del datatable

```assets\css\style.css```
pertenece a la base del sistema, se encuentra estilos que se usan para la mayoria del sistema y tabla como ser botones, selects, modales, colores


Para el uso del nuevo template, se realiza modificaciones dentro de esos
archivos, para el funcionamiento y modificacion de estilo,


## Template Phoenix


```
bootstrap/bootstrap.min.js    V5.2.3
```

El template solo usa los scripts de Bootstrap y como fuente de estilos usa  `assets/css/theme-rtl.css`

- assets/css/theme-rtl.css
- assets/js/phoenix.js

```assets/css2/theme-rtl.css``` contiene todas las clases base para el template,

```assets/js2/phoenix.js```
contiene todas las funciones base para el template

Change timezone ->AppModel:16
