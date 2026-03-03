var open = true;
var windowSize = window.innerWidth;
var diferentesTelas = (windowSize <= 800) ? 250 : 300;
var targetSizeMenu = (windowSize <= 400) ? 200 : diferentesTelas;
const menu = document.querySelector('.menu-icon');
const sidebar = document.querySelector('.sidebar');
const contentElements = document.querySelectorAll('header,.main-content');
const mainContent = document.querySelector('.main-content');
const menuSidebar = document.querySelector('.menu');
const topo = document.querySelector('.topo');

if(windowSize <= 768){
    /*$('.menu').css('width',0).css('padding',0);*/
    open = false;
}

menu.addEventListener('click',function(){
    if(open){
        //O menu está aberto
        // Animação para esconder o menu
        sidebar.style.transition = 'width 0.4s, padding 0.4s';
        sidebar.style.width = '0px';
        sidebar.style.padding = '0px';

        setTimeout(function() {
            open = false;
        }, 400);

        // Ajusta o conteúdo para ocupar 100% da largura
        contentElements.forEach(function(el) {
            el.style.width = '100%';
            el.style.transition = 'left 0.4s';
            el.style.left = '0px';
        });
        mainContent.style.display = 'block';
        menuSidebar.style.display = 'none';
        topo.style.display = 'none'; 

        setTimeout(function() {
            open = false;
        }, 400);
    }else{
        //o menu está fechado
        if(windowSize > 768){
            sidebar.style.transition = 'width 0.4s, padding 0.4s';
            sidebar.style.width = '20%';
            sidebar.style.padding = '20px';

            setTimeout(function() {
                open = true;
            }, 400);

            contentElements.forEach(function(el) {
                el.style.width = '80%';
                el.style.transition = 'left 0.4s';
                el.style.left = '20%';
            });
            menuSidebar.style.display = 'block';
            topo.style.display = 'block';

            setTimeout(function() {
                open = true;
            }, 400);
        }else if(windowSize < 768 && windowSize > 500){
            
            sidebar.style.transition = 'width 0.4s, padding 0.4s';
            sidebar.style.width = '20%';
            sidebar.style.padding = '20px';

            setTimeout(function() {
                open = true;
            }, 400);

            contentElements.forEach(function(el) {
                el.style.width = '80%';
                el.style.transition = 'left 0.4s';
                el.style.left = '20%';
            });
            menuSidebar.style.display = 'block';
            topo.style.display = 'block';

            setTimeout(function() {
                open = true;
            }, 400);  
        }else if(windowSize < 500){
            sidebar.style.transition = 'width 0.4s, padding 0.4s';
            sidebar.style.width = '60%';
            sidebar.style.padding = '20px';

            setTimeout(function() {
                open = true;
            }, 400);

            contentElements.forEach(function(el) {
                //el.style.width = '40%';
                el.style.transition = 'left 0.4s';
                el.style.left = '60%';
            });
            mainContent.style.display = 'none';
            menuSidebar.style.display = 'block';
            topo.style.display = 'block';

            setTimeout(function() {
                open = true;
            }, 400); 
        }
    }
});

window.addEventListener('resize', function() {
    if(this.window.innerWidth > 1100){
        open = true;
        if(sidebar) {
            sidebar.style.width = '20%';
            sidebar.style.padding = '20px';
        }
        contentElements.forEach(function(el) {
            el.style.width = '80%';
            el.style.left = '20%';
        });
    }else if(this.window.innerWidth <= 1100 && this.window.innerWidth > 1000){
        open = true;
        if(sidebar) {
            sidebar.style.width = '20%';
            sidebar.style.padding = '20px';
        }
        contentElements.forEach(function(el) {
            el.style.width = '80%';
            el.style.left = '20%';
        });
    }else if(this.window.innerWidth <= 1000 && this.window.innerWidth >= 100){
        open = false;
        if(sidebar) {
            sidebar.style.width = '0px';
            sidebar.style.padding = '0px';
        }
        contentElements.forEach(function(el) {
            el.style.width = '100%';
            el.style.left = '0px';
        });
    }
});



