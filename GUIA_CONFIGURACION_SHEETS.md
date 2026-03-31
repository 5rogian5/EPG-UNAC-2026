# 📊 Guía de Configuración: Google Sheets (Portal EPG-UNAC)

Esta guía detalla cómo debes estructurar las pestañas en tu Google Spreadsheet para que el **Formulario de Inscripción Dinámico** funcione correctamente sincronizado con tu estructura de base de datos (`db.sql`).

---

## 🏗️ Estructura de Pestañas (Tabs)
Debes crear exactamente estas **3 pestañas** en tu archivo de Google Sheets. Asegúrate de que la **primera fila** sea la de encabezados.

---

### 1. Pestaña: `UNIDADES`
Representa las facultades o unidades académicas. El sistema las usa para resolver el nombre de la facultad automáticamente.

| Columna A: ID | Columna B: Nombre_Unidad |
| :---: | :--- |
| 1 | Facultad de Ingeniería de Sistemas |
| 2 | Facultad de Ciencias Contables |
| 3 | Facultad de Ciencias de la Salud |
| 4 | Facultad de Ingeniería Pesquera |

---

### 2. Pestaña: `TIPOS_PROGRAMAS`
Estos son los grados académicos que aparecerán como botones de selección (Maestría, Doctorado, etc.).

| Columna A: ID | Columna B: Nombre_Tipo |
| :---: | :--- |
| 1 | Maestría |
| 2 | Doctorado |
| 3 | Especialidad |

---

### 3. Pestaña: `PROGRAMAS_UNIDADES`
Tabla maestra que conecta todo. Aquí etiquetas cada programa con su facultad y tipo usando los **IDs**.

| Columna A: ID | Columna B: ID_Unidad | Columna C: ID_Tipo | Columna D: Nombre_Programa |
| :---: | :---: | :---: | :--- |
| 1 | 1 | 1 | Maestría en Ingeniería de Sistemas |
| 2 | 1 | 2 | Doctorado en Ingeniería de Sistemas |
| 3 | 2 | 1 | Maestría en Auditoría y Control de Gestión |
| 4 | 3 | 1 | Maestría en Salud Pública |
| 5 | 3 | 3 | Especialidad en Cuidados Intensivos |

#### 📝 Explicación de Relaciones:
- **`ID_Unidad`**: Debe coincidir con un **ID** de la pestaña `UNIDADES`.
- **`ID_Tipo`**: Debe coincidir con un **ID** de la pestaña `TIPOS_PROGRAMAS`.

---

## 💡 Recomendaciones de Llenado
1. **IDs Únicos**: Asegúrate de que los IDs nunca se repitan en la misma tabla.
2. **Nombres Limpios**: Evita espacios innecesarios al inicio o final de los nombres.
3. **No Mover Columnas**: El sistema lee por orden de columna (A, B, C, D).
4. **Actualización**: Una vez llenes los datos, refresca tu página del portal y los cambios se verán reflejados automáticamente.

---

### 🔒 Seguridad
Recuerda que estas tablas son de **LECTURA**. Los datos de los postulantes se escribirán en una pestaña aparte (por defecto la primera del archivo, a menos que especifiques otra en el controlador).
