-- ==========================================================
-- 1. MÓDULO DE ACCESOS Y ROLES
-- ==========================================================

CREATE TABLE Roles (
  Id_Rol INT PRIMARY KEY,
  Nombre_Rol VARCHAR(50) NOT NULL
);

CREATE TABLE Usuarios (
  Id_Usuario INT PRIMARY KEY,
  Id_Rol INT,
  Correo VARCHAR(100) UNIQUE NOT NULL,
  Password VARCHAR(255) NOT NULL,
  Estado INT DEFAULT 1,
  CONSTRAINT FK_Usuarios_Roles FOREIGN KEY (Id_Rol) REFERENCES Roles(Id_Rol)
);

-- ==========================================================
-- 2. MÓDULO DE IDENTIDAD (PERSONAS)
-- ==========================================================

CREATE TABLE Personas (
  Id_Persona INT PRIMARY KEY,
  Id_Usuario INT UNIQUE,
  DNI VARCHAR(20) UNIQUE NOT NULL,
  Nombres VARCHAR(100) NOT NULL,
  Apellidos VARCHAR(100) NOT NULL,
  Fecha_Nacimiento DATE,
  CONSTRAINT FK_Personas_Usuarios FOREIGN KEY (Id_Usuario) REFERENCES Usuarios(Id_Usuario)
);

CREATE TABLE Persona_Telefonos (
  Id_Telefono INT PRIMARY KEY,
  Id_Persona INT,
  Numero VARCHAR(20),
  Tipo VARCHAR(50),
  CONSTRAINT FK_Telefonos_Personas FOREIGN KEY (Id_Persona) REFERENCES Personas(Id_Persona)
);

-- ==========================================================
-- 3. MÓDULO ORGANIZACIONAL Y ASIGNACIÓN
-- ==========================================================

CREATE TABLE Unidades (
  Id_Unidad INT PRIMARY KEY,
  Nombre_Unidad VARCHAR(150) NOT NULL
);

CREATE TABLE Personal_Unidades (
  Id_PersonalUnidad INT PRIMARY KEY,
  Id_Usuario INT,
  Id_Unidad INT,
  Fecha_Asignacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT FK_Personal_Usuarios FOREIGN KEY (Id_Usuario) REFERENCES Usuarios(Id_Usuario),
  CONSTRAINT FK_Personal_Unidades FOREIGN KEY (Id_Unidad) REFERENCES Unidades(Id_Unidad)
);

-- ==========================================================
-- 4. MÓDULO ACADÉMICO (OFERTA)
-- ==========================================================

CREATE TABLE Tipos_Programas (
  Id_TipoPrograma INT PRIMARY KEY,
  Nombre_Tipo VARCHAR(100),
  Costos TEXT,
  Requisitos TEXT,
  Numero_Cuenta VARCHAR(50)
);

CREATE TABLE Programas (
  Id_Programa INT PRIMARY KEY,
  Id_Unidad INT,
  Id_TipoPrograma INT,
  Nombre_Programa VARCHAR(255) NOT NULL,
  Descripcion TEXT,
  Malla_Curricular TEXT,
  CONSTRAINT FK_Programas_Unidades FOREIGN KEY (Id_Unidad) REFERENCES Unidades(Id_Unidad),
  CONSTRAINT FK_Programas_Tipos FOREIGN KEY (Id_TipoPrograma) REFERENCES Tipos_Programas(Id_TipoPrograma)
);

-- ==========================================================
-- 5. MÓDULO DE ADMISIÓN Y SEGUIMIENTO
-- ==========================================================

CREATE TABLE Inscripciones (
  Id_Inscrito INT PRIMARY KEY,
  Id_Persona INT,
  Id_Programa INT,
  Fecha_Registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  Medio_Conocimiento VARCHAR(100),
  CONSTRAINT FK_Inscripciones_Personas FOREIGN KEY (Id_Persona) REFERENCES Personas(Id_Persona),
  CONSTRAINT FK_Inscripciones_Programas FOREIGN KEY (Id_Programa) REFERENCES Programas(Id_Programa)
);

CREATE TABLE Estados_Seguimiento (
  Id_EstadoSeguimiento INT PRIMARY KEY,
  Nombre_Estado VARCHAR(50)
);

CREATE TABLE Postulantes (
  Id_Postulante INT PRIMARY KEY,
  Id_Inscrito INT UNIQUE,
  Id_EstadoSeguimiento INT,
  Carpeta_Postulante VARCHAR(255),
  Mensaje_Estado TEXT,
  Fecha_Registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT FK_Postulantes_Inscripciones FOREIGN KEY (Id_Inscrito) REFERENCES Inscripciones(Id_Inscrito),
  CONSTRAINT FK_Postulantes_Estados FOREIGN KEY (Id_EstadoSeguimiento) REFERENCES Estados_Seguimiento(Id_EstadoSeguimiento)
);

CREATE TABLE Postulantes_Recursos (
  Id_Recurso INT PRIMARY KEY,
  Id_Postulante INT,
  Nombre_Archivo VARCHAR(255),
  Url_Archivo VARCHAR(255),
  Tipo_Documento VARCHAR(100),
  CONSTRAINT FK_Recursos_Postulantes FOREIGN KEY (Id_Postulante) REFERENCES Postulantes(Id_Postulante)
);

-- ==========================================================
-- 6. MÓDULO DE APRENDIZAJE (CURSOS)
-- ==========================================================

CREATE TABLE Cursos (
  Id_Curso INT PRIMARY KEY,
  Nombre_Curso VARCHAR(200) NOT NULL,
  Estado INT DEFAULT 1
);

CREATE TABLE Sesiones (
  Id_Sesion INT PRIMARY KEY,
  Id_Curso INT,
  Nombre_Sesion VARCHAR(200),
  Url_Video VARCHAR(255),
  Orden INT,
  CONSTRAINT FK_Sesiones_Cursos FOREIGN KEY (Id_Curso) REFERENCES Cursos(Id_Curso)
);

CREATE TABLE Materiales (
  Id_Material INT PRIMARY KEY,
  Id_Sesion INT,
  Nombre_Material VARCHAR(200),
  Tipo_Archivo VARCHAR(50),
  Url_Descarga VARCHAR(255),
  CONSTRAINT FK_Materiales_Sesiones FOREIGN KEY (Id_Sesion) REFERENCES Sesiones(Id_Sesion)
);