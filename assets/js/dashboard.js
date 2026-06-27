document.addEventListener('DOMContentLoaded', function() {
    
    console.log(' Dashboard cargado correctamente');
    
    // 1. Efecto de conteo animado en las tarjetas
    const numeros = document.querySelectorAll('.card-number');
    numeros.forEach(function(elemento) {
        const texto = elemento.textContent;
        const numero = parseFloat(texto.replace(/[^0-9.]/g, ''));
        
        if (!isNaN(numero)) {
            let contador = 0;
            const duracion = 1000; // 1 segundo
            const incremento = numero / (duracion / 16);
            
            const animar = setInterval(function() {
                contador += incremento;
                if (contador >= numero) {
                    elemento.textContent = texto;
                    clearInterval(animar);
                } else {
                    elemento.textContent = Math.floor(contador);
                }
            }, 16);
        }
    });
    
    // 2. Fecha y hora en tiempo real
    const reloj = document.createElement('div');
    reloj.style.cssText = 'font-size:12px; color:#64748b; margin-top:4px;';
    reloj.id = 'reloj-dashboard';
    
    const titulo = document.querySelector('.page-title p');
    if (titulo) {
        titulo.parentNode.insertBefore(reloj, titulo.nextSibling);
    }
    
    function actualizarReloj() {
        const ahora = new Date();
        const fecha = ahora.toLocaleDateString('es-BO');
        const hora = ahora.toLocaleTimeString('es-BO');
        document.getElementById('reloj-dashboard').textContent = `🕐 ${fecha} - ${hora}`;
    }
    actualizarReloj();
    setInterval(actualizarReloj, 1000);
    
    // 3. Efecto hover en las tarjetas (mejorado)
    const cards = document.querySelectorAll('.card');
    cards.forEach(function(card) {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
            this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.08)';
            this.style.transition = 'all 0.3s ease';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 1px 3px rgba(0,0,0,0.08)';
        });
    });
    
    // 4. Mensaje de bienvenida personalizado
    const user = document.querySelector('.user-name');
    if (user) {
        const nombre = user.textContent;
        const hora = new Date().getHours();
        let saludo = 'Buenos días';
        if (hora >= 12 && hora < 19) saludo = 'Buenas tardes';
        if (hora >= 19) saludo = 'Buenas noches';
        
        const bienvenida = document.querySelector('.page-title h1');
        if (bienvenida) {
            // No sobreescribir el título, solo agregar un mensaje
            const mensaje = document.createElement('span');
            mensaje.style.cssText = 'font-size:14px; font-weight:400; color:#64748b; margin-left:12px;';
            mensaje.textContent = `${saludo}, ${nombre}`;
            bienvenida.appendChild(mensaje);
        }
    }
});