function toggle(btnGroup, btn , value) {
    let buttons = document.getElementById(btnGroup).getElementsByTagName('button');
    
    Array.from(buttons).forEach(function(button) {
        button.classList.remove('active');
    });

    btn.classList.add('active');
    document.getElementById(btnGroup).getElementsByTagName('input')[0].value = value;
}

function verification(){
    let niveaux = Array.from(document.getElementById('niveau').getElementsByTagName('button')); 
    let discplines = Array.from(document.getElementById('discpline').getElementsByTagName('button')); 

    let niveau_selected =  niveaux.some(btn => btn.classList.contains('active'));
    let discpline_selected =  discplines.some(btn => btn.classList.contains('active'));

    if(!discpline_selected){
        document.getElementById("discpline_error").style.display = "block";
        return false ;
    }if(!niveau_selected){
         document.getElementById("niveau_error").style.display = "block";
         return false ;
    }
    if(discpline_selected && niveau_selected){
        return true ;
    }

}