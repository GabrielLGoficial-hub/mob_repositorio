//eventos do react
const {useState} = React;
//variaveis dos campos do formulario
function fetchFormData(form){
    fetch("/controllers/registroController.php", {
        method: "POST",
        body: JSON.stringify({
            nome: form.nome,
            senha: form.senha,
            confirmarSenha: form.confirmarSenha,
            tipo: form.tipo
        }),
        headers: {
            "Content-Type": "application/json"
        }
    })
    .then(response => {
        try{
            if(!response.ok) {
                throw new Error("Erro na requisição: " + response.status);
            }
            return response.json();
        }catch(error){
            console.log(error.message);
        }
    })
    .then(data => {
        try{
            if(data.sucess){
                setMessage(data.message);
                setHasError(false);
            }else{
                throw new Error("Erro no cadastro: " + data.message);
            }
        }catch(error){
            console.error("Erro ao processar a resposta JSON:", error.message);
        }
    })
    .catch(error => {
        console.error("Erro na requisição:", error.message);
    });
}

function BuildForm(){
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
    setForm((currentForm) => ({...currentForm,[name]:value}));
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
        fetchFormData(form);
}
return (
<>
    <h1 class="title">Cadastro de Usuário</h1>
    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" className="form-input" value={form.nome} onChange={handleChange} />
    <label for="senha">Senha:</label>
    <input type="password" id="senha" name="senha" className="form-input" value={form.senha} onChange={handleChange} />
    <label for="confirmarSenha">Confirmar Senha:</label>
    <input type="password" id="confirmarSenha" className="form-input" name="confirmarSenha" value={form.confirmarSenha} onChange={handleChange} />
    <label for="tipo">Função:</label>
    <select id="tipo" name="tipo" value={form.tipo} className="form-input" onChange={handleChange}>
        <option value="">Selecione</option>
        <option value="administrador">Administrador</option>
        <option value="usuario">Usuario</option>
        <option value="lider">Líder</option>
        <option value="organizacao">Organizacao</option>
    </select>
    <button type="submit" className="button" onClick={handleSubmit}>Cadastrar</button>
</>
);
}

const registroForm = ReactDOM.createRoot(document.getElementById("registro-form"));
registroForm.render(<BuildForm />);                     fefefefeefe 