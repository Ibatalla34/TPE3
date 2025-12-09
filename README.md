

## Integrantes :

Iván Batalla(ibatalla132@gmail.com)
Tomas viñals (tomas.vinals@gmail.com)


## descripcion

El Trabajo tiene como objetivo desarrollar un catalogo de futbol, con un diseño de api rest full


## ENDPOINTS:
#### Listar Jugadores:

para listar jugadores utilizamos el verbo GET con el endpoint: http://localhost/TPE3/api/jugadores/

**Query params:**

http://localhost/TPE3/api/jugadores?orderBy= (categoria por la que se desea ordenar)

-nombre
-pais
-altura
-goles

**Direccion:** forma en la que se ordena el query param enviado
ASC = se ordena de forma ascendente(por defecto).
DESC = se ordena de forma descendente

- **filtrado**( se puede filtrar la busqueda por jugadores que no han convertido goles)

    - nogoal : si se especifica como true, se filtra por jugadores que no han convertido goles
    (http://localhost/TPE3/api/jugadores?nogoal=true).




***ejemplo***

    para ordenar por goles y de forma descendente se utiliza:  GET http://localhost/TPE3/api/jugadores?orderBy=goles&dir=DESC


#### Ver jugador:
    Con el verbo get y el endpoint: http://localhost/TPE3/api/jugadores/:id

    te muestra el jugador que desees
 


####  Agregar Jugadores:
Para agregar jugadores utilizamos el verbo POST con el endpoint: http://localhost/TPE3/api/jugadores/  

**AVISO**: deberemos usar una clave y valores  en la seccion body de nuestro Postman.

{ "nombre": "Lamine yamal", "pais": "España", (todos los valores que tenga la tabla de jugadores) }

####  Eliminar Jugador:
para eliminar jugadores utilizamos el verbo DELETE con el endpoint:  http://localhost/TPE3/api/jugadores/:ID 

(es obligatorio que luego de "jugadores/" se agregue un id para poder seleccionar el jugador )


####  Editar Jugador:
para editar el jugador utilizamos el verbo PUT con el endpoint http://localhost/TPE3/api/jugadores/:ID.

(es obligatorio que luego de "jugadores/" se agregue un id para poder seleccionar el jugador )
y al igual que para agregar jugador, debemos rellenar los valores en el body del postman