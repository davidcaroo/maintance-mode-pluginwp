# WordPress Maintenance Mode Plugin - Especificaciones Completas

## Información General del Plugin

**Nombre del Plugin:** Custom Maintenance Mode Pro  
**Versión:** 1.0.0  
**Descripción:** Plugin profesional de modo de mantenimiento con diseño personalizable, animaciones y countdown timer.  
**Autor:** Tu Nombre/Empresa  
**Requiere WordPress:** 5.0 o superior  
**Requiere PHP:** 7.4 o superior

---

## Estructura de Archivos

```
custom-maintenance-mode/
├── custom-maintenance-mode.php (archivo principal)
├── admin/
│   ├── admin-settings.php (página de configuración)
│   ├── admin-styles.css (estilos del panel admin)
│   └── admin-scripts.js (scripts del panel admin)
├── public/
│   ├── maintenance-template.php (template de la página de mantenimiento)
│   ├── maintenance-styles.css (estilos frontend)
│   └── maintenance-scripts.js (scripts frontend)
├── assets/
│   ├── default-logo.png (logo por defecto)
│   └── construction-workers.gif (gif por defecto de constructores)
└── readme.txt
```

---

## Archivo Principal: custom-maintenance-mode.php

### Header del Plugin
```php
/*
Plugin Name: Custom Maintenance Mode Pro
Plugin URI: https://tudominio.com
Description: Plugin profesional de modo de mantenimiento con diseño personalizable, logo, gif de constructores, frase animada y countdown timer
Version: 1.0.0
Author: Tu Nombre
Author URI: https://tudominio.com
License: GPL v2 or later
Text Domain: custom-maintenance-mode
*/
```

### Funcionalidades Principales

1. **Activación del Modo Mantenimiento**
   - Checkbox para activar/desactivar el modo mantenimiento
   - Cuando está activo, mostrar la página personalizada a usuarios no logueados
   - Permitir acceso normal a administradores

2. **Sistema de Subida de Archivos**
   - Campo para subir logo personalizado (PNG, JPG, SVG)
   - Campo para subir gif de constructores personalizado
   - Usar WordPress Media Library
   - Validación de tipos de archivo
   - Preview en tiempo real en el panel admin

3. **Configuración de Texto**
   - Campo de texto para frase personalizada (opcional)
   - Si no hay frase, no mostrar nada
   - La frase debe aparecer con efecto de "typewriter" (escribiendo)
   - Color del texto: usar variaciones de azul zafiro (#0F52BA)

4. **Countdown Timer**
   - Campos para configurar fecha y hora de finalización
   - Date picker y time picker integrados
   - Mostrar días, horas, minutos y segundos
   - Cuando llegue a cero, mostrar mensaje "¡Ya casi estamos listos!"
   - Diseño con números grandes y etiquetas en azul zafiro

---

## Panel de Administración (admin/admin-settings.php)

### Diseño del Panel

**Título de la Página:** "Configuración de Mantenimiento"

**Secciones del Panel:**

#### 1. Control de Activación
- Toggle switch moderno para activar/desactivar modo mantenimiento
- Color azul zafiro (#0F52BA) cuando está activo
- Texto descriptivo: "Activa el modo de mantenimiento para mostrar la página personalizada a los visitantes"

#### 2. Personalización Visual
**Subsección: Logo de la Empresa**
- Botón "Subir Logo" que abre Media Library
- Preview del logo actual (150x150px)
- Botón "Eliminar Logo" (rojo discreto)
- Texto de ayuda: "Tamaño recomendado: 200x200px o superior"

**Subsección: GIF de Constructores**
- Botón "Subir GIF de Constructores" que abre Media Library
- Preview del gif actual (200x200px)
- Botón "Eliminar GIF"
- Texto de ayuda: "Formato: GIF animado. Tamaño recomendado: 300x300px"

#### 3. Contenido de Texto
- Campo de texto grande (textarea) para la frase personalizada
- Placeholder: "Ejemplo: Estamos trabajando para ofrecerte una mejor experiencia..."
- Checkbox: "Mostrar frase con efecto de escritura"
- Contador de caracteres (máximo recomendado: 150)

#### 4. Countdown Timer
- Date Picker para seleccionar fecha de finalización
- Time Picker para seleccionar hora
- Preview del tiempo restante actual
- Checkbox: "Activar countdown timer"
- Campo de texto para mensaje cuando el timer llegue a cero

#### 5. Configuración de Colores
- Color Picker para el color principal (default: #0F52BA - Azul Zafiro)
- Color Picker para el color secundario (default: #1E90FF - Azul brillante)
- Preview de cómo se verán los colores

#### 6. Botón de Guardar
- Botón grande y prominente "Guardar Cambios"
- Color de fondo: azul zafiro
- Texto blanco
- Hover effect con sombra
- Mensaje de confirmación al guardar

### Estilos del Panel Admin (admin/admin-styles.css)

```css
/* Usar diseño moderno y limpio */
/* Color principal: #0F52BA (Azul Zafiro) */
/* Color secundario: #1E90FF */
/* Fondo: #F8F9FA (gris muy claro) */
/* Bordes redondeados: 8px */
/* Sombras suaves para depth */
/* Typography: Usar fuentes system-ui o -apple-system */
```

**Características de diseño:**
- Cards con sombra para cada sección
- Espaciado generoso (padding: 24px)
- Transiciones suaves en todos los elementos interactivos
- Iconos para cada sección (usar dashicons de WordPress)
- Responsive design para tablets y móviles

---

## Página de Mantenimiento Frontend (public/maintenance-template.php)

### Layout de la Página

**Estructura HTML:**
```
<div class="maintenance-wrapper">
  <div class="maintenance-container">
    <div class="maintenance-content">
      <!-- Logo -->
      <div class="logo-section">
        <img src="[logo-url]" alt="Logo" class="company-logo">
      </div>
      
      <!-- GIF de Constructores -->
      <div class="animation-section">
        <img src="[gif-url]" alt="En construcción" class="construction-gif">
      </div>
      
      <!-- Frase Personalizada con efecto typewriter -->
      <div class="message-section">
        <h2 class="typed-message"></h2>
      </div>
      
      <!-- Countdown Timer -->
      <div class="countdown-section">
        <div class="countdown-timer">
          <div class="time-unit">
            <span class="time-number" id="days">00</span>
            <span class="time-label">Días</span>
          </div>
          <div class="time-unit">
            <span class="time-number" id="hours">00</span>
            <span class="time-label">Horas</span>
          </div>
          <div class="time-unit">
            <span class="time-number" id="minutes">00</span>
            <span class="time-label">Minutos</span>
          </div>
          <div class="time-unit">
            <span class="time-number" id="seconds">00</span>
            <span class="time-label">Segundos</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
```

### Estilos Frontend (public/maintenance-styles.css)

**Especificaciones de Diseño:**

1. **Página Completa**
   - Background: Gradiente sutil de blanco a gris muy claro
   - Alternativamente: fondo blanco puro (#FFFFFF)
   - Height: 100vh (pantalla completa)
   - Display: flex, center content vertical y horizontalmente

2. **Container Principal**
   - Max-width: 1200px
   - Centrado con margin auto
   - Padding: 40px
   - Background: blanco con sombra suave
   - Border-radius: 16px

3. **Logo**
   - Tamaño: max-width 250px, height auto
   - Centrado horizontalmente
   - Margin-bottom: 40px
   - Animación sutil: fade in al cargar

4. **GIF de Constructores**
   - Posicionado junto al logo (mismo nivel horizontal)
   - Tamaño: 300px x 300px aprox
   - Margin-left: 60px del logo
   - Display: inline-block junto al logo

5. **Frase Personalizada**
   - Font-size: 24px
   - Color: azul zafiro (#0F52BA)
   - Font-weight: 500
   - Text-align: center
   - Margin: 60px 0 40px 0
   - Line-height: 1.6
   - Efecto typewriter animado con cursor parpadeante

6. **Countdown Timer**
   - Display: grid con 4 columnas (días, horas, minutos, segundos)
   - Gap: 30px entre elementos
   - Cada unidad de tiempo:
     - Background: azul zafiro claro (#E8F2FF)
     - Border: 2px solid azul zafiro (#0F52BA)
     - Border-radius: 12px
     - Padding: 24px
     - Números: font-size 48px, font-weight bold, color azul zafiro oscuro
     - Labels: font-size 14px, color gris oscuro, uppercase
   - Sombra suave en hover
   - Transiciones smooth

7. **Responsive Design**
   - En móviles (<768px):
     - Logo y GIF apilados verticalmente
     - GIF reducido a 200px
     - Countdown en 2x2 grid
     - Números del countdown más pequeños (36px)
     - Padding reducido

8. **Animaciones**
   - Fade in suave al cargar la página (0.8s)
   - Typewriter effect para el texto (velocidad: 50-80ms por carácter)
   - Cursor parpadeante en el texto
   - Countdown actualización cada segundo con transición smooth
   - Hover effects en elementos interactivos

### Scripts Frontend (public/maintenance-scripts.js)

**Funcionalidades JavaScript:**

1. **Efecto Typewriter**
```javascript
// Implementar efecto de escritura carácter por carácter
// Velocidad: 70ms por carácter
// Cursor parpadeante al final
// Cuando termine de escribir, mantener texto visible
```

2. **Countdown Timer**
```javascript
// Obtener fecha objetivo desde PHP
// Calcular diferencia en tiempo real
// Actualizar cada segundo
// Formato: 2 dígitos con cero adelante (01, 02, etc.)
// Cuando llegue a cero:
  // Detener contador
  // Mostrar mensaje personalizado
  // Opcional: añadir confetti o celebración visual
```

3. **Animaciones de Entrada**
```javascript
// Fade in del logo (delay: 0s)
// Fade in del gif (delay: 0.2s)
// Iniciar typewriter (delay: 0.5s)
// Fade in del countdown (delay: 1s)
```

---

## Opciones de Base de Datos

**Guardar en wp_options como array serializado:**

```php
$maintenance_options = array(
    'enabled' => false,
    'logo_url' => '',
    'gif_url' => '',
    'custom_message' => '',
    'show_typewriter' => true,
    'countdown_enabled' => false,
    'countdown_date' => '',
    'countdown_time' => '',
    'countdown_end_message' => '¡Ya casi estamos listos!',
    'primary_color' => '#0F52BA',
    'secondary_color' => '#1E90FF'
);
```

---

## Funciones de Seguridad

1. **Validación de Usuarios**
   - Verificar capabilities: 'manage_options'
   - Nonce fields en todos los formularios
   - Sanitizar todos los inputs del usuario

2. **Validación de Archivos**
   - Permitir solo: image/png, image/jpeg, image/svg+xml, image/gif
   - Tamaño máximo: 5MB
   - Validar con wp_check_filetype()

3. **Escape de Output**
   - Usar esc_html(), esc_url(), esc_attr() apropiadamente
   - Sanitize en guardado: sanitize_text_field(), sanitize_textarea_field()

---

## Hooks y Filtros

**Actions necesarios:**
- `admin_menu` - para añadir página de configuración
- `admin_enqueue_scripts` - para cargar estilos/scripts del admin
- `template_redirect` - para mostrar página de mantenimiento
- `wp_enqueue_scripts` - para cargar estilos/scripts del frontend

**Filters opcionales:**
- `maintenance_mode_template` - permitir personalizar template
- `maintenance_mode_colors` - filtrar colores
- `maintenance_mode_message` - filtrar mensaje

---

## Características de UX/UI Profesional

1. **Feedback Visual**
   - Loading spinners al subir archivos
   - Mensajes de éxito (verde) y error (rojo)
   - Confirmaciones antes de eliminar
   - Preview en tiempo real

2. **Accesibilidad**
   - Labels apropiados en todos los campos
   - ARIA labels donde sea necesario
   - Contraste de colores WCAG AA compliant
   - Keyboard navigation friendly

3. **Performance**
   - Lazy loading de images
   - Minificar CSS/JS en producción
   - Caché de assets cuando sea posible
   - Optimizar countdown para no afectar performance

4. **Internacionalización**
   - Todas las strings deben ser traducibles
   - Usar __(), _e(), esc_html__() con text domain 'custom-maintenance-mode'
   - Preparar archivo .pot para traducciones

---

## Detalles de Color Azul Zafiro

**Paleta Principal:**
- Azul Zafiro Principal: `#0F52BA`
- Azul Zafiro Oscuro: `#0A3A82`
- Azul Zafiro Claro: `#4A7FCC`
- Azul Zafiro Muy Claro (backgrounds): `#E8F2FF`

**Uso de Colores:**
- Títulos principales: Azul Zafiro Principal
- Botones primarios: Azul Zafiro Principal (bg), blanco (text)
- Botones primarios hover: Azul Zafiro Oscuro
- Borders y líneas: Azul Zafiro Claro
- Backgrounds de secciones: Azul Zafiro Muy Claro
- Links: Azul Zafiro Principal
- Labels del countdown: Azul Zafiro Principal

---

## Testing y Validación

**Verificar:**
1. Modo mantenimiento se activa/desactiva correctamente
2. Administradores pueden acceder normalmente
3. Usuarios no logueados ven la página de mantenimiento
4. Logo y GIF se suben y muestran correctamente
5. Efecto typewriter funciona suavemente
6. Countdown actualiza en tiempo real
7. Responsive en móviles, tablets y desktop
8. Compatible con temas populares
9. No hay conflictos con otros plugins
10. Performance optimizada (<2s carga)

---

## Notas Adicionales para GitHub Copilot

- Usar código limpio y bien comentado
- Seguir WordPress Coding Standards
- Implementar escape y sanitización en todos lados
- Crear funciones reutilizables
- Documentar funciones complejas
- Usar names prefixing: `cmm_` (custom maintenance mode) para evitar conflictos
- Incluir inline documentation (DocBlocks)
- Implementar error handling apropiado
- Considerar backwards compatibility

---

## Entregables Finales

1. Plugin funcional y completo
2. Código comentado y documentado
3. readme.txt para el directorio de plugins
4. Screenshots del panel admin y frontend
5. Archivo de instalación con valores por defecto
6. Documentación de usuario básica

---

**¡Listo para implementar!** 🚀

Este documento contiene todas las especificaciones necesarias para que GitHub Copilot genere un plugin profesional de modo de mantenimiento para WordPress con diseño moderno, excelente UX/UI y el esquema de colores azul zafiro solicitado.