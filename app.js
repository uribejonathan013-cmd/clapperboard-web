document.addEventListener('DOMContentLoaded', () => {

  // =========================================================================
  // 1. VALIDACIÓN EN TIEMPO REAL Y AL ENVIAR (REGISTRO.HTML)
  // =========================================================================
  const formRegistro = document.getElementById('form-registro');
  const inputEmail = document.getElementById('email');
  const inputPassword = document.getElementById('password');
  const inputConfirmPassword = document.getElementById('confirmar-password') || 
                               document.getElementById('confirm_password') || 
                               document.getElementById('confirmarPassword');

  function actualizarEstadoCampo(input, esValido, mensajeError) {
    if (!input) return;

    let contenedor = input.parentElement;
    let mensajeSpan = contenedor.querySelector('.mensaje-error-dinamico');

    if (!mensajeSpan) {
      mensajeSpan = document.createElement('span');
      mensajeSpan.className = 'mensaje-error-dinamico';
      mensajeSpan.style.fontSize = '0.8rem';
      mensajeSpan.style.marginTop = '5px';
      mensajeSpan.style.display = 'block';
      mensajeSpan.style.fontWeight = 'bold';
      contenedor.appendChild(mensajeSpan);
    }

    if (esValido) {
      input.style.borderColor = '#38a169';
      input.style.outline = '2px solid #38a169';
      mensajeSpan.textContent = '';
    } else {
      input.style.borderColor = '#e53e3e';
      input.style.outline = '2px solid #e53e3e';
      mensajeSpan.style.color = '#e53e3e';
      mensajeSpan.textContent = mensajeError;
    }
  }

  const validarEmail = () => {
    if (!inputEmail) return false;
    const valor = inputEmail.value.trim();
    const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const esValido = regexEmail.test(valor);

    actualizarEstadoCampo(
      inputEmail, 
      esValido, 
      valor === '' ? 'El correo electrónico es obligatorio.' : 'Ingresa un correo válido (ej. usuario@dominio.com)'
    );
    return esValido;
  };

  const validarPassword = () => {
    if (!inputPassword) return false;
    const valor = inputPassword.value;
    const esValida = valor.length >= 8 && /[A-Z]/.test(valor) && /[0-9]/.test(valor);

    actualizarEstadoCampo(
      inputPassword, 
      esValida, 
      'La contraseña requiere al menos 8 caracteres, 1 mayúscula y 1 número.'
    );

    if (inputConfirmPassword && inputConfirmPassword.value !== '') {
      validarConfirmPassword();
    }
    return esValida;
  };

  const validarConfirmPassword = () => {
    if (!inputConfirmPassword) return false;
    const valor = inputConfirmPassword.value;
    const passOriginal = inputPassword ? inputPassword.value : '';
    const coincide = valor !== '' && valor === passOriginal;

    actualizarEstadoCampo(
      inputConfirmPassword,
      coincide,
      valor === '' ? 'Debes confirmar tu contraseña.' : 'Las contraseñas no coinciden.'
    );
    return coincide;
  };

  if (inputEmail) {
    inputEmail.addEventListener('input', validarEmail);
    inputEmail.addEventListener('keyup', validarEmail);
    if (inputEmail.value.trim() !== '') validarEmail();
  }

  if (inputPassword) {
    inputPassword.addEventListener('input', validarPassword);
    inputPassword.addEventListener('keyup', validarPassword);
  }

  if (inputConfirmPassword) {
    inputConfirmPassword.addEventListener('input', validarConfirmPassword);
    inputConfirmPassword.addEventListener('keyup', validarConfirmPassword);
  }

  if (formRegistro) {
    formRegistro.addEventListener('submit', (e) => {
      const emailOk = validarEmail();
      const passOk = validarPassword();
      const confirmOk = validarConfirmPassword();

      if (!emailOk || !passOk || !confirmOk) {
        e.preventDefault();
        alert('Por favor, corrige los campos marcados en rojo antes de registrarte.');
      }
    });
  }

  // =========================================================================
  // 2. VALIDACIÓN EN EL CLIENTE PARA INICIO DE SESIÓN (LOGIN.HTML)
  // =========================================================================
  const formLogin = document.getElementById('form-login');
  const inputLoginEmail = document.getElementById('login-email');
  const inputLoginPassword = document.getElementById('login-password');

  if (inputLoginEmail) {
    inputLoginEmail.addEventListener('input', () => {
      const valor = inputLoginEmail.value.trim();
      const esValido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor);
      actualizarEstadoCampo(
        inputLoginEmail,
        esValido,
        valor === '' ? 'Ingresa tu correo electrónico.' : 'Sintaxis de correo inválida.'
      );
    });
  }

  if (inputLoginPassword) {
    inputLoginPassword.addEventListener('input', () => {
      const esValida = inputLoginPassword.value.length >= 8;
      actualizarEstadoCampo(
        inputLoginPassword,
        esValida,
        'La contraseña debe tener al menos 8 caracteres.'
      );
    });
  }

  if (formLogin) {
    formLogin.addEventListener('submit', (e) => {
      const emailVal = inputLoginEmail ? inputLoginEmail.value.trim() : '';
      const passVal = inputLoginPassword ? inputLoginPassword.value : '';
      const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (!regexEmail.test(emailVal) || passVal.length < 8) {
        e.preventDefault();
        alert('Verifica que el correo tenga formato válido y la contraseña al menos 8 caracteres.');
      }
    });
  }

  // =========================================================================
  // 3. CONTROL DESLIZANTE DE ESTRELLAS (CALIFICAR.PHP / EDITAR.PHP)
  // =========================================================================
  const inputEstrellas = document.getElementById('input-estrellas');
  const valorEstrellas = document.getElementById('valor-estrellas');

  if (inputEstrellas && valorEstrellas) {
    inputEstrellas.addEventListener('input', () => {
      valorEstrellas.textContent = `⭐ ${parseFloat(inputEstrellas.value).toFixed(1)} / 5`;
    });
  }

  // =========================================================================
  // 4. BUSCADOR DINÁMICO, ESTADÍSTICAS Y FILTRO DE RESEÑAS (CALIFICAR.PHP)
  // =========================================================================
  const buscadorPelicula = document.getElementById('buscador-pelicula');
  const fichaPelicula = document.getElementById('ficha-pelicula');
  const formCrudResena = document.getElementById('form-crud-resena');

  if (buscadorPelicula && typeof CATALOGO_PELICULAS !== 'undefined') {
    const actualizarVistaPelicula = () => {
      const textoBuscado = buscadorPelicula.value.trim().toLowerCase();
      
      // Buscar coincidencia exacta en el catálogo
      const peliEncontrada = CATALOGO_PELICULAS.find(
        p => p.titulo.toLowerCase() === textoBuscado
      );

      const filas = document.querySelectorAll('.fila-resena');
      const filaSinResenas = document.getElementById('fila-sin-resenas');
      const tituloTabla = document.getElementById('titulo-tabla-resenas');

      let totalUsuarios = 0;
      let sumaEstrellas = 0;

      // Filtrar reseñas para mostrar únicamente las de la película seleccionada
      filas.forEach(fila => {
        const peliFila = fila.getAttribute('data-pelicula').toLowerCase();
        const calif = parseFloat(fila.getAttribute('data-calificacion')) || 0;

        if (peliEncontrada && peliFila === peliEncontrada.titulo.toLowerCase()) {
          fila.style.display = '';
          totalUsuarios++;
          sumaEstrellas += calif;
        } else {
          fila.style.display = 'none';
        }
      });

      if (filaSinResenas) {
        filaSinResenas.style.display = (totalUsuarios === 0) ? '' : 'none';
      }

      // Actualizar ficha visual (imagen, porcentaje y número de calificaciones)
      if (peliEncontrada && fichaPelicula) {
        fichaPelicula.style.display = 'flex';
        document.getElementById('ficha-imagen').src = 'img/' + peliEncontrada.imagen;
        document.getElementById('ficha-titulo').textContent = peliEncontrada.titulo;
        document.getElementById('ficha-genero').textContent = peliEncontrada.genero;
        if (tituloTabla) tituloTabla.textContent = `Reseñas de "${peliEncontrada.titulo}"`;

        const promedio = totalUsuarios > 0 ? (sumaEstrellas / totalUsuarios) : 0;
        const porcentaje = Math.round((promedio / 5) * 100);

        document.getElementById('ficha-porcentaje').textContent = `${porcentaje}%`;
        document.getElementById('ficha-promedio').textContent = `⭐ ${promedio.toFixed(1)} / 5`;
        document.getElementById('ficha-usuarios').textContent = `${totalUsuarios}`;
      } else if (fichaPelicula) {
        fichaPelicula.style.display = 'none';
        if (tituloTabla) tituloTabla.textContent = 'Selecciona o escribe una película válida';
      }
    };

    // Ejecutar al cargar la página y cada vez que el usuario escriba o elija una película
    actualizarVistaPelicula();
    buscadorPelicula.addEventListener('input', actualizarVistaPelicula);
    buscadorPelicula.addEventListener('change', actualizarVistaPelicula);

    // Evitar que envíen una película que no exista en el catálogo
    if (formCrudResena) {
      formCrudResena.addEventListener('submit', (e) => {
        const textoBuscado = buscadorPelicula.value.trim().toLowerCase();
        const existe = CATALOGO_PELICULAS.some(p => p.titulo.toLowerCase() === textoBuscado);
        if (!existe) {
          e.preventDefault();
          alert('Por favor, escribe y selecciona una película válida de la lista.');
        }
      });
    }
  }

});