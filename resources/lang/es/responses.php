<?php

return [
    'ok' => 'La solicitud se completó correctamente.', // 200
    'created' => 'Se creó el recurso solicitado.', // 201
    'accepted' => 'Se aceptó la solicitud para su procesamiento.', // 202
    'no_content' => 'La solicitud se completó sin contenido adicional.', // 204
    'bad_request' => 'La solicitud no tiene un formato válido.', // 400
    'unauthorized' => 'Debes iniciar sesión para continuar.', // 401
    'forbidden' => 'No tienes permiso para realizar esta acción.', // 403
    'not_found' => 'No se encontró el recurso solicitado.', // 404
    'method_not_allowed' => 'El método solicitado no está permitido para este recurso.', // 405
    'conflict' => 'La solicitud entra en conflicto con el estado actual del recurso.', // 409
    'unsupported_media_type' => 'El tipo de contenido enviado no es compatible.', // 415
    'unprocessable_entity' => 'No se pudieron procesar los datos enviados. Revisa los valores e inténtalo de nuevo.', // 422
    'too_many_requests' => 'Se recibieron demasiadas solicitudes. Inténtalo de nuevo más tarde.', // 429
    'internal_server_error' => 'Un error interno impidió completar la solicitud.', // 500
    'bad_gateway' => 'El servidor recibió una respuesta no válida de otro servicio.', // 502
    'service_unavailable' => 'El servicio no está disponible en este momento.', // 503
    'gateway_timeout' => 'El servidor no recibió a tiempo la respuesta de otro servicio.', // 504
];
