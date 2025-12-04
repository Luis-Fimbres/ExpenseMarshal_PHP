let index_dropDown_status = false;
let dashboard_dropDown_status = false;

window.onload = () => {
    index_dropDown_status = false;
    dashboard_dropDown_status = false;
    if(document.getElementById('alert')){
        if(!document.getElementById('alert').classList.contains("noAlert")){
            console.log("LOG");
            setTimeout(removeAlert,4000);
        }
    }
}
function removeAlert(){
    console.log("Time Passed");
    document.getElementById('alert').classList.add("noAlert");
}
function index_dropDown_menu(){
    if (index_dropDown_status){
        document.getElementById('index_drop-down').style.display = 'none'
        document.querySelector("#hamburger > button > svg").style.fill = '#F1F5F9'
        index_dropDown_status = false
    }
    else{
        document.getElementById('index_drop-down').style.display = 'block'
        document.querySelector("#hamburger > button > svg").style.fill = '#2563EB'
        index_dropDown_status = true
    }
}
function dashboard_dropDown_menu(){
    if (dashboard_dropDown_status){
        document.getElementById('side_bar').style.display = ''
        document.querySelector("#hamburger > button > svg").style.fill = '#F1F5F9'
        dashboard_dropDown_status = false
    }
    else{
        document.getElementById('side_bar').style.display = 'flex'
        document.querySelector("#hamburger > button > svg").style.fill = '#2563EB'
        dashboard_dropDown_status = true
    }
}
function showSubcategories(event){
    if (event.parentNode.parentNode.children[1].style.display == 'block'){
        event.parentNode.parentNode.children[1].style.display = '';
        event.style.transform = 'rotate(0deg)';
        event.parentNode.parentNode.children[1].children[event.parentNode.parentNode.children[1].children.length - 2].children[0].style.display = '';
        event.parentNode.parentNode.children[1].children[event.parentNode.parentNode.children[1].children.length - 2].children[0].value = '';
        event.parentNode.parentNode.children[1].children[event.parentNode.parentNode.children[1].children.length - 1].innerHTML = "<p>Add a Subcategory</p>";
    }
    else{
        event.parentNode.parentNode.children[1].style.display = 'block';
        event.style.transform = 'rotate(28deg)';
    }
}
function addSubcategory(event){
    if(event.innerHTML == "<p>Cancel</p>"){
        event.parentNode.children[event.parentNode.children.length - 2].children[0].style.display = '';
        event.parentNode.children[event.parentNode.children.length - 2].children[0].value = "";
        event.innerHTML = "<p>Add a Subcategory</p>";
    }
    else{
        event.parentNode.children[event.parentNode.children.length - 2].children[0].style.display = 'block';
        event.innerHTML = "<p>Cancel</p>";
        event.parentNode.children[event.parentNode.children.length - 2].children[0].focus();
    }
}
function updateList(){
    const selCategory = document.getElementById('categoryInput').value;
    console.log(selCategory);
    const category = document.querySelectorAll('section#addTransaction > div > form > datalist#CATLIST > option');
    const datalist = document.querySelectorAll('section#addTransaction > div > form > datalist');
    const subCategory = document.getElementById('subCategoryInput');
    var checker = false;
    var checker2 = false;

    category.forEach(categoryC => {
        console.log(categoryC.value);
    })

    category.forEach(categoryC => {
        if(categoryC.value == selCategory){
            document.getElementById('categoryInputSend').value = categoryC.id;
            console.log(document.getElementById('categoryInputSend').value);
            checker2 = true;
            datalist.forEach(datalistC => {
                if(datalistC.id.slice(2) == categoryC.id){
                    subCategory.setAttribute('list', "DT"+categoryC.id);
                    document.getElementById('categoryInputSend').value = categoryC.id;
                    checker = true;
                }
            });
        }
    });

    if(!checker){
        subCategory.setAttribute('list','');
    }
    if(!checker2){
        document.getElementById('categoryInputSend').value = '';
    }
}
function updateSubCategoryId(){
    const datalists = document.querySelectorAll('section#addTransaction > div > form > datalist');
    const input = document.getElementById('subCategoryInput');
    const categorySel = document.getElementById('categoryInputSend');
    var checker = false;

    datalists.forEach(datalist => {
        if(categorySel.value == datalist.id.slice(2)){
            Array.from(datalist.children).forEach(option =>{
                if(input.value == option.value){
                    document.getElementById('subCategoryInputSend').value = option.id;
                    checker = true;
                }
            });
        }
    });

    if(!checker){
        document.getElementById('subCategoryInputSend').value = '';
    }
}
function showSubcategories2(event){
    if (event.parentNode.parentNode.children[1].style.display == 'block'){
        event.parentNode.parentNode.children[1].style.display = '';
        event.style.transform = 'rotate(0deg)';
    }
    else{
        event.parentNode.parentNode.children[1].style.display = 'block';
        event.style.transform = 'rotate(28deg)';
    }
}
function editAccount(event){
    if(event.innerText == "Edit"){
        event.innerText = "Cancel";
        event.style = "border-color:red;";
        document.getElementById("accountOwner").style = "border: darkblue 2px solid;";
        document.getElementById("accountUserName").style = "border: darkblue 2px solid;";
        document.getElementById("accountOwner").removeAttribute('readonly');
        document.getElementById("accountUserName").removeAttribute('readonly');
        document.getElementById("btnSave").classList.remove("disableButtonAS");
        document.getElementById("btnSave").type = 'submit';
    }
    else if(event.innerText == "Cancel"){
        event.innerText = "Edit";
        event.style = "border-color:#2563EB;";
        document.getElementById("accountOwner").style = "";
        document.getElementById("accountUserName").style = "";
        document.getElementById("accountOwner").readOnly = true;
        document.getElementById("accountUserName").readOnly = true;
        document.getElementById("btnSave").classList.add("disableButtonAS");
        document.getElementById("btnSave").type = 'button';
        window.location.reload();
    }
    else{
        console.log("There was been an error");
    }
}