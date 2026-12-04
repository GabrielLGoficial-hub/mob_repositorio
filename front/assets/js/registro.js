//eventos do react
const {useState} = React;
//variaveis dos campos do formulario
function buildForm(){
const [form, setForm] = useState({
    nome: "",
    senha: "",
    confirmarSenha: "",
    tipo: ""
});
const [message, setMessage] = useState("");
const [hasError, setHasError] = useState(false);

function handleChange(event){
    const{name, value} = event.target;
    setForm((currentFrom) => ({...currentForm,[name]:value}));
    setMessage("");
}

function handleSubmit(event){
    event.preventDefault();
        if(form.senha !== form.confirmarSenha){
            setHasError(true);
            setMessage("As senhas estão diferentes");
            return;
        }
        setHasError(false);
        setMessage("Formulario sem divergencias");
}
return (
<>
    <h1 class="form-title">Cadastro de Usuário</h1>
    
</>
);
}