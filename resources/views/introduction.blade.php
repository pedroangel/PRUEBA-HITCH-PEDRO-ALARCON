@extends('layout')
@section('content')
<div class="p-2 p-sm-3 p-md-4" style="overflow-x: hidden;">
    <h4 class="text-uppercase mb-3 mb-md-4 fw-bold fs-5 fs-md-4">
        <i class="fas fa-code me-2 text-primary"></i>Prueba Técnica: Implementación CRUD de Pagos
    </h4>

    <div class="alert alert-info rounded-3 mb-3">
        <h5 class="alert-heading fw-bold">
            <i class="fas fa-bullseye me-2"></i>Objetivo
        </h5>
        <p class="mb-0">El objetivo de esta prueba técnica es que completes la funcionalidad de un CRUD (Crear, Leer,
            Actualizar, Eliminar) para una tabla de pagos en un proyecto básico de Laravel. Se te
            proporciona una estructura inicial del proyecto, y tu tarea será completar las
            funcionalidades faltantes para gestionar los pagos.</p>
    </div>

    <div class="alert alert-secondary rounded-3 mb-3">
        <h5 class="alert-heading fw-bold">
            <i class="fas fa-tasks me-2"></i>Descripción del Proyecto
        </h5>
        <p>Ya existe un controlador básico llamado <code class="bg-dark text-white px-2 py-1 rounded">PaymentsController</code>, que tiene las
            siguientes funciones:</p>
        <ul class="mb-0">
            <li><i class="fas fa-list me-2 text-primary"></i><code>index()</code>: Para mostrar la lista de pagos.</li>
            <li><i class="fas fa-plus-circle me-2 text-success"></i><code>create()</code>: Para mostrar el formulario de creación de pagos.</li>
        </ul>
        <p class="mt-2 mb-0">Debes completar el CRUD siguiendo los pasos indicados a continuación.</p>
    </div>

    <!-- Paso 1: Configuración de la Base de Datos -->
    <div class="card mb-3 border-0 shadow-sm rounded-3">
        <div class="card-header bg-primary text-white rounded-top-3">
            <i class="fas fa-database me-2"></i>
            <strong>Paso 1: Configuración de la Base de Datos (MySQL o SQLite)</strong>
        </div>
        <div class="card-body p-3">
            <p>Como parte de esta prueba, tendrás la flexibilidad de elegir entre usar
                <strong>MySQL</strong> o <strong>SQLite</strong> como tu base de datos. A continuación,
                se detallan los pasos para configurar cada opción.
            </p>

            <div class="accordion" id="databaseSetupAccordion">
                <!-- Opción A: MySQL -->
                <div class="accordion-item border rounded-3 mb-2">
                    <h2 class="accordion-header" id="headingMySQL">
                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseMySQL" aria-expanded="true"
                            aria-controls="collapseMySQL">
                            <i class="fas fa-database me-2 text-primary"></i>
                            Opción A: Usar MySQL como Base de Datos
                        </button>
                    </h2>
                    <div id="collapseMySQL" class="accordion-collapse collapse show"
                        aria-labelledby="headingMySQL" data-bs-parent="#databaseSetupAccordion">
                        <div class="accordion-body">
                            <p><strong>Asegurarte de que MySQL esté instalado y corriendo</strong> en
                                tu máquina (por ejemplo, a través de <em>XAMPP</em> o <em>WAMP</em>).</p>

                            <h6 class="mt-3 fw-bold">1. Crear la base de datos:</h6>
                            <ul>
                                <li>Abre tu cliente MySQL o phpMyAdmin.</li>
                                <li>Crea una base de datos nueva para tu proyecto, por ejemplo:
                                    <code class="bg-light px-2 py-1 rounded">prueba_tecnica</code>.
                                </li>
                            </ul>

                            <h6 class="mt-3 fw-bold">2. Configurar el archivo <code>.env</code>:</h6>
                            <p>Abre el archivo <code>.env</code> en la raíz de tu proyecto Laravel y
                                asegúrate de configurar los parámetros de conexión para MySQL:</p>
                            <pre class="bg-dark text-white p-3 rounded-3" style="overflow-x: auto; white-space: pre-wrap; word-wrap: break-word;"><code>DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=prueba_tecnica
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña</code></pre>
                            <p>Estos valores deben coincidir con tu configuración de MySQL (nombre de la
                                base de datos, usuario y contraseña).</p>

                            <h6 class="mt-3 fw-bold">3. Verificar la Configuración:</h6>
                            <p>Para verificar que todo está bien, crea e intenta correr una migración y revisa
                                si la base de datos <code>prueba_tecnica</code> de MYSQL es modificada con las
                                tablas creadas.</p>
                        </div>
                    </div>
                </div>

                <!-- Opción B: SQLite -->
                <div class="accordion-item border rounded-3">
                    <h2 class="accordion-header" id="headingSQLite">
                        <button class="accordion-button collapsed fw-semibold" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseSQLite"
                            aria-expanded="false" aria-controls="collapseSQLite">
                            <i class="fas fa-database me-2 text-success"></i>
                            Opción B: Usar SQLite como Base de Datos
                        </button>
                    </h2>
                    <div id="collapseSQLite" class="accordion-collapse collapse"
                        aria-labelledby="headingSQLite" data-bs-parent="#databaseSetupAccordion">
                        <div class="accordion-body">
                            <p><strong>SQLite</strong> es una base de datos ligera que no requiere
                                instalación de un servidor de base de datos. Es ideal para pruebas y
                                desarrollo rápido.</p>

                            <h6 class="mt-3 fw-bold">1. Crear el archivo de base de datos SQLite:</h6>
                            <ul>
                                <li>En la raíz de tu proyecto Laravel, navega a la carpeta
                                    <code>database/</code>.
                                </li>
                                <li>Crea un archivo vacío llamado <code>database.sqlite</code>. Puedes
                                    hacerlo manualmente:</li>
                                <ul class="mt-2">
                                    <li><strong>Método 1:</strong> Crea un archivo vacío desde el explorador
                                        de archivos en
                                        <code>ruta-proyecto\prueba-tecnica-laravel\database\</code> y
                                        nómbralo <code>database.sqlite</code>.
                                    </li>
                                    <li><strong>Método 2 (usando PowerShell):</strong> Ejecuta el siguiente
                                        comando en PowerShell dentro de la carpeta
                                        <code>database</code>:
                                    </li>
                                    <pre class="bg-dark text-white p-2 rounded-3 mt-2" style="overflow-x: auto; white-space: pre-wrap; word-wrap: break-word;"><code>New-Item -Path .\database\database.sqlite -ItemType File</code></pre>
                                </ul>
                            </ul>

                            <h6 class="mt-3 fw-bold">2. Configurar el archivo <code>.env</code>:</h6>
                            <p>Abre el archivo <code>.env</code> en la raíz de tu proyecto y ajusta la
                                configuración para usar SQLite:</p>
                            <pre class="bg-dark text-white p-3 rounded-3" style="overflow-x: auto; white-space: pre-wrap; word-wrap: break-word;"><code>DB_CONNECTION=sqlite
DB_DATABASE=database\database.sqlite</code></pre>

                            <h6 class="mt-3 fw-bold">3. Verificar la Configuración:</h6>
                            <p>Para verificar que todo está bien, crea e intenta correr una migración y revisa
                                si la base de datos <code>database.sqlite</code> es modificada con las
                                tablas creadas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Paso 2: Crear la Migración y el Modelo -->
    <div class="card mb-3 border-0 shadow-sm rounded-3">
        <div class="card-header bg-primary text-white rounded-top-3">
            <i class="fas fa-table me-2"></i>
            <strong>Paso 2: Crear la Migración y el Modelo</strong>
        </div>
        <div class="card-body p-3">
            <p>Deberás crear una migración para la tabla <code>payments</code> que contenga los campos
                necesarios para registrar un pago. Los campos requeridos son:</p>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Campo</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>id</code></td>
                            <td>INT AUTO_INCREMENT PK</td>
                            <td>Identificador único</td>
                        </tr>
                        <tr>
                            <td><code>description</code></td>
                            <td>VARCHAR(255)</td>
                            <td>Descripción del pago</td>
                        </tr>
                        <tr>
                            <td><code>price</code></td>
                            <td>INT</td>
                            <td>Precio del pago</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-3">Una vez que hayas creado la migración, también deberás generar el modelo
                <code>Payment</code>, asegurándote de que esté correctamente configurado para trabajar
                con la tabla <code>payments</code>.
            </p>
        </div>
    </div>

    <!-- Paso 3: Completar la Funcionalidad del Listado (index) -->
    <div class="card mb-3 border-0 shadow-sm rounded-3">
        <div class="card-header bg-primary text-white rounded-top-3">
            <i class="fas fa-list me-2"></i>
            <strong>Paso 3: Completar la Funcionalidad del Listado (index)</strong>
        </div>
        <div class="card-body p-3">
            <p>En el método <code>index()</code> del controlador, deberás obtener todos los pagos
                registrados en la base de datos y mostrarlos en la vista correspondiente. Esta vista
                (<code>list.blade.php</code>) deberá mostrar los pagos dentro de la tabla existente, incluyendo opciones
                para editar y eliminar cada pago.</p>
        </div>
    </div>

    <!-- Paso 4: Implementar la Funcionalidad de Creación -->
    <div class="card mb-3 border-0 shadow-sm rounded-3">
        <div class="card-header bg-primary text-white rounded-top-3">
            <i class="fas fa-plus-circle me-2"></i>
            <strong>Paso 4: Implementar la Funcionalidad de Creación</strong>
        </div>
        <div class="card-body p-3">
            <p>Debes completar la funcionalidad para permitir que los usuarios creen nuevos pagos a
                través de un formulario en la vista correspondiente (<code>create.blade.php</code>).</p>
            <ul>
                <li>Deberás validar los campos (<code>description</code> y <code>price</code>) cuando se envíen los datos del formulario.</li>
                <li>En caso de que la validación falle, deberás redirigir de nuevo al formulario de
                    creación, mostrando el mensaje de error correspondiente.</li>
                <li>Si la validación es exitosa, se debe crear el pago en la base de datos.</li>
                <li>Si la creación es exitosa, redirige al listado de pagos mostrando un mensaje de éxito. En caso de error, retorna al formulario de creación con el mensaje de error correspondiente.</li>
            </ul>
        </div>
    </div>

    <!-- Paso 5: Implementar la Funcionalidad de Edición -->
    <div class="card mb-3 border-0 shadow-sm rounded-3">
        <div class="card-header bg-primary text-white rounded-top-3">
            <i class="fas fa-edit me-2"></i>
            <strong>Paso 5: Implementar la Funcionalidad de Edición</strong>
        </div>
        <div class="card-body p-3">
            <p>Deberás implementar la funcionalidad para que los usuarios puedan editar un pago
                existente a través de un formulario en la vista correspondiente (<code>edit.blade.php</code>).</p>
            <ul>
                <li>Crear un método <code>edit</code> que permita mostrar el formulario de edición con los datos del pago actual.</li>
                <li>Asegúrate de que el formulario muestre los valores actuales del pago que se está editando.</li>
                <li>Implementa la lógica para que, una vez enviados los datos editados, se validen y se actualice el pago en la base de datos (<code>método update</code>).</li>
                <li>En caso de éxito, redirige al listado de pagos con un mensaje de éxito. Si ocurre algún error, redirige al formulario de edición mostrando el mensaje de error.</li>
            </ul>
        </div>
    </div>

    <!-- Paso 6: Implementar la Funcionalidad de Eliminación -->
    <div class="card mb-3 border-0 shadow-sm rounded-3">
        <div class="card-header bg-primary text-white rounded-top-3">
            <i class="fas fa-trash-alt me-2"></i>
            <strong>Paso 6: Implementar la Funcionalidad de Eliminación</strong>
        </div>
        <div class="card-body p-3">
            <p>Deberás implementar la funcionalidad para que los usuarios puedan eliminar un pago (<code>método destroy</code>).</p>
            <ul>
                <li>Asegúrate de que el sistema verifique que el pago existe antes de intentar eliminarlo.</li>
                <li>Si el pago existe, elimina el registro de la base de datos y redirige al listado de pagos con un mensaje de éxito.</li>
                <li>Si el pago no existe, muestra un mensaje de error indicando que el registro no fue encontrado.</li>
            </ul>
        </div>
    </div>

    <!-- Paso 7: Manejo de Notificaciones -->
    <div class="card mb-3 border-0 shadow-sm rounded-3">
        <div class="card-header bg-primary text-white rounded-top-3">
            <i class="fas fa-bell me-2"></i>
            <strong>Paso 7: Manejo de Notificaciones</strong>
        </div>
        <div class="card-body p-3">
            <p>Durante todo el proceso de creación, edición y eliminación, es importante que se utilicen
                notificaciones para informar al usuario sobre el resultado de la acción que ha
                realizado. Puedes utilizar las siguientes claves para los mensajes:</p>
            <ul>
                <li><code class="bg-success text-white px-2 py-1 rounded">alert-success</code>: Para notificaciones de éxito (cuando una operación se realiza correctamente).</li>
                <li><code class="bg-danger text-white px-2 py-1 rounded">alert-error</code>: Para notificaciones de error (cuando ocurre algún problema).</li>
            </ul>
            <pre class="bg-dark text-white p-3 rounded-3 mt-2" style="overflow-x: auto; white-space: pre-wrap; word-wrap: break-word;"><code>return redirect()->route('payments')->with('alert-success', 'Pago creado correctamente');</code></pre>
        </div>
    </div>

    <!-- Paso 8: Asegurarse de las Rutas y Navegación -->
    <div class="card mb-3 border-0 shadow-sm rounded-3">
        <div class="card-header bg-primary text-white rounded-top-3">
            <i class="fas fa-road me-2"></i>
            <strong>Paso 8: Asegurarse de las Rutas y Navegación</strong>
        </div>
        <div class="card-body p-3">
            <p>Finalmente, deberás asegurarte de que el flujo entre las diferentes vistas funcione
                correctamente, permitiendo a los usuarios:</p>
            <ul>
                <li>Ver el listado de pagos.</li>
                <li>Crear nuevos pagos.</li>
                <li>Editar pagos existentes.</li>
                <li>Eliminar pagos.</li>
            </ul>
            <p>Asegúrate de que las rutas para cada una de estas acciones estén correctamente definidas
                y que los enlaces o botones en las vistas permitan a los usuarios navegar entre las
                distintas funcionalidades de manera intuitiva.</p>
        </div>
    </div>

    <!-- Conclusión -->
    <div class="alert alert-warning rounded-3 mb-0">
        <h5 class="alert-heading fw-bold">
            <i class="fas fa-trophy me-2"></i>Conclusión
        </h5>
        <p class="mb-0">Al completar esta prueba técnica, deberás haber implementado un CRUD completo para la gestión
            de pagos, asegurándote de validar correctamente los datos, mostrar mensajes de notificación
            al usuario y permitir la navegación fluida entre las diferentes partes del sistema. No
            olvides verificar que todas las operaciones (crear, leer, actualizar, eliminar) funcionen
            correctamente antes de finalizar tu desarrollo.</p>
    </div>
</div>
@endsection