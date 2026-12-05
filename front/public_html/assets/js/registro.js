//eventos do react
const {useState} = React;
//variaveis dos campos do formulario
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
    <button type="submit" className="button">Cadastrar</button>
</>
);
}

const registroForm = ReactDOM.createRoot(document.getElementById("registro-form"));
registroForm.render(<BuildForm />);