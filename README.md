
Participantes:

Iván Batalla(ibatalla132@gmail.com)
Tomas viñals (tomas.vinals@gmail.com)

ENDPOINTS:
Listar Jugadores:

para listar jugadores utilizamos el verbo GET con el endpoint: http://localhost/TPE3/api/jugadores/


Agregar Jugadores:
Para agregar jugadores utilizamos el verbo POST con el endpoint: http://localhost/TPE3/api/jugadores/  

AVISO: deberemos usar una clave y valores  en la seccion body de nuestro Postman.

{ "nombre": "Lamine yamal", "pais": "España", (todos los valores que tenga la tabla de jugadores) }

Eliminar Jugador:
para eliminar jugadores utilizamos el verbo DELETE con el endpoint:  http://localhost/TPE3/api/jugadores/:ID 

(es obligatorio que luego de "jugadores/" se agregue un id para poder seleccionar el jugador )


Editar Jugador:
para editar el jugador utilizamos el verbo PUT con el endpoint http://localhost/TPE3/api/jugadores/:ID.

(es obligatorio que luego de "jugadores/" se agregue un id para poder seleccionar el jugador )
y al igual que para agregar jugador, debemos rellenar los valores en el body del postman