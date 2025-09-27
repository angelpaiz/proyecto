CREATE DATABASE IF NOT EXISTS optica;
USE optica;

CREATE TABLE IF NOT EXISTS recetas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  od_ref_esfera VARCHAR(20),
  od_ref_cilindro VARCHAR(20),
  od_ref_eje VARCHAR(20),
  od_ref_av VARCHAR(20),
  od_ref_ae VARCHAR(20),
  od_ref_prisma VARCHAR(20),
  oi_ref_esfera VARCHAR(20),
  oi_ref_cilindro VARCHAR(20),
  oi_ref_eje VARCHAR(20),
  oi_ref_av VARCHAR(20),
  oi_ref_ae VARCHAR(20),
  oi_ref_prisma VARCHAR(20),
  od_esfera VARCHAR(20),
  od_cilindro VARCHAR(20),
  od_eje VARCHAR(20),
  od_av VARCHAR(20),
  od_dp VARCHAR(20),
  oi_esfera VARCHAR(20),
  oi_cilindro VARCHAR(20),
  oi_eje VARCHAR(20),
  oi_av VARCHAR(20),
  oi_dp VARCHAR(20),
  impresion_clinica TEXT,
  tratamiento TEXT,
  proxima_cita VARCHAR(50)
);
