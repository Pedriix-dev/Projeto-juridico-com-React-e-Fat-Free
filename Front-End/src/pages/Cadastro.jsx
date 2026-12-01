import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { api } from '../api'

function Cadastro() {
  const [form, setForm] = useState({ nome: '', email: '', oab: '', senha: '', confirmar: '' })
  const [mensagem, setMensagem] = useState(null)
  const navigate = useNavigate()

  function mudarCampo(e) {
    setForm({ ...form, [e.target.name]: e.target.value })
  }

  async function cadastrar(e) {
    e.preventDefault()

    if (form.senha !== form.confirmar) {
      setMensagem({ status: 400, message: 'As senhas não são iguais' })
      return
    }

    const resposta = await api('/cadastro', 'POST', {
      nome: form.nome,
      email: form.email,
      oab: form.oab,
      senha: form.senha,
    })

    setMensagem(resposta)

    // se deu certo, vai para o login depois de 2 segundos
    if (resposta.status === 200) {
      setTimeout(() => navigate('/login'), 2000)
    }
  }

  return (
    <div className="tela-login">
      <form className="caixa-login" onSubmit={cadastrar}>
        <h1>Cadastro de advogado</h1>
        <p>Crie seu acesso ao sistema</p>

        <label>Nome do advogado</label>
        <input name="nome" value={form.nome} onChange={mudarCampo} required />

        <label>E-mail de acesso</label>
        <input type="email" name="email" value={form.email} onChange={mudarCampo} required />

        <label>OAB</label>
        <input name="oab" placeholder="ex: SP 123456" value={form.oab} onChange={mudarCampo} required />

        <label>Senha</label>
        <input type="password" name="senha" value={form.senha} onChange={mudarCampo} required />

        <label>Confirmar senha</label>
        <input type="password" name="confirmar" value={form.confirmar} onChange={mudarCampo} required />

        {mensagem && (
          <div className={'mensagem ' + (mensagem.status === 200 ? 'sucesso' : 'erro')}>{mensagem.message}</div>
        )}

        <button type="submit">Cadastrar</button>

        <p className="link-login">
          Já tem conta? <Link to="/login">Entrar</Link>
        </p>
      </form>
    </div>
  )
}

export default Cadastro
