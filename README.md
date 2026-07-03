# EspoCRM para Recursos Humanos (RRHH) y Reclutamiento

Este repositorio contiene una instalación de **EspoCRM** adaptada y preconfigurada para el caso de uso de **Gestión de Recursos Humanos (RRHH), Selección de Personal y Reclutamiento**. 

Viene configurado automáticamente en **Español** y cuenta con un generador de **Datos de Prueba** (Cuentas/Departamentos, Contactos/Empleados, Candidatos, Vacantes, Entrevistas en Calendario, Casos y Base de Conocimientos).

---

## 🛠️ Requisitos Previos

Antes de comenzar, asegúrate de tener instalado en tu sistema:
*   **Docker** y **Docker Compose**
    *   *O bien, **Podman** con soporte de `podman compose` si estás en Fedora/RedHat/CentOS.*

---

## 🚀 Instalación Rápida (Un solo paso)

Hemos creado un script que se encarga de descargar las imágenes oficiales, levantar los servicios, configurar el idioma a español e inyectar todos los datos de prueba de RRHH de forma automática.

Solo debes clonar este repositorio y ejecutar el script en tu terminal:

```bash
# 1. Clonar el repositorio
git clone https://github.com/danoriveravk-wq/ESPOCRM-EN-ESPA-OL-MAS-EJEMPLOS.git
cd ESPOCRM-EN-ESPA-OL-MAS-EJEMPLOS

# 2. Dar permisos de ejecución al instalador
chmod +x setup.sh

# 3. Ejecutar la instalación
./setup.sh
```

El script se encargará de levantar todo. Una vez finalizado, verás un mensaje de éxito.

---

## 🔑 Credenciales y Acceso

Una vez levantado el sistema, puedes ingresar desde tu navegador web:

*   **URL:** [http://localhost:8088](http://localhost:8088)
*   **Usuario administrador por defecto:** `admin`
*   **Contraseña por defecto:** `password`

---

## 📂 ¿Qué datos de prueba de RRHH incluye?

El script de inicialización puebla automáticamente los siguientes módulos del CRM:
1.  **Cuentas (Departamentos internos):** Estructurado con departamentos corporativos (TI, Operaciones, Marketing, Finanzas).
2.  **Contactos (Empleados):** Empleados cargados con sus respectivos cargos técnicos y administrativos.
3.  **Referencias (Postulantes / Candidatos):** Candidatos reales en distintos estados del funnel de postulación.
4.  **Oportunidades (Vacantes / Búsquedas):** Búsquedas de perfiles activas (Senior Python, DevOps, etc.) asociadas a sus presupuestos salariales correspondientes.
5.  **Calendario y Actividades:** Entrevistas técnicas y psicolaborales ya agendadas y enlazadas directamente a tu usuario `admin` para que aparezcan visualmente en el calendario de inmediato.
6.  **Casos (Solicitudes de Personal):** Tickets internos sobre liquidaciones de sueldo o credenciales de acceso.
7.  **Base de Conocimientos (Políticas):** Manual de bienvenida a nuevos talentos y políticas de trabajo híbrido.
