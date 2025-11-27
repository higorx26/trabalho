create database empresa;
use empresa;
create table empresa(
cnpj int (20) unique not null,
razaosocial varchar (100) not null,
endereço varchar (100) not null,
bairro varchar (100) not null,
cep int (10) not null,
situacao varchar (10) not null


);