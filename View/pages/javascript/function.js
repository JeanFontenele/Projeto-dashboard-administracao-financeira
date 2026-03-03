var botao_detalheDebitos = document.querySelector('#detalhes-debitos');

botao_detalheDebitos.addEventListener('click',function(){
    var menu = document.getElementById('detalhes-gastos');
    if(menu.style.height == '0px'){
        //console.log("Clicado no 300");
        menu.style.height = '200px';
        menu.style.borderTop = '2px solid black';
        menu.style.borderBottom = '2px solid black';
        setTimeout(function(){
            document.getElementById('lista-gastos').style.display = 'block';
        },600);
    }else{
        //console.log("Clicado no 0");
        setTimeout(function(){
            menu.style.height = '0px';   
            menu.style.borderTop = 'none';
            menu.style.borderBottom = 'none';    
        },100);
        document.getElementById('lista-gastos').style.display = 'none';
    }   
});




   