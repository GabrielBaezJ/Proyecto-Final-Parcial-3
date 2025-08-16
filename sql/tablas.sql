CREATE TABLE usuarios (
  id_usuario int(11) NOT NULL,
  nombre varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  edad int(11) DEFAULT NULL,
  telefono varchar(20) NOT NULL
);

CREATE TABLE materias (
  id_materia int(11) NOT NULL,
  nombre varchar(255) NOT NULL,
  nrc varchar(10) NOT NULL
);

CREATE TABLE notas (
  id_nota int(11) NOT NULL,
  usuario_id int(11) NOT NULL,
  materia_id int(11) NOT NULL,
  n1 decimal(5,2) NOT NULL,
  n2 decimal(5,2) NOT NULL,
  n3 decimal(5,2) NOT NULL,
  promedio decimal(5,2) NOT NULL,
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id_usuario`),
  FOREIGN KEY (`materia_id`) REFERENCES `materias`(`id_materia`)
);

