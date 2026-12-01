import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { api } from '../api'

function Login() {
  const [email, setEmail] = useState('')
  const [senha, setSenha] = useState('')
  const [erro, setErro] = useState('')
  const navigate = useNavigate()

  async function entrar(e) {
    e.preventDefault()
    setErro('')

    const resposta = await api('/login', 'POST', { email, senha })

    if (resposta.status === 200) {
      // guarda o token para mandar nas proximas requisicoes
      localStorage.setItem('token', resposta.data.token)
      localStorage.setItem('nome', resposta.data.nome)
      localStorage.setItem('advogado', resposta.data.advogado)
      localStorage.setItem('oab', resposta.data.oab)
      navigate('/')
    } else {
      setErro(resposta.message)
    }
  }

  return (
    <div className="tela-login">
      <form className="caixa-login" onSubmit={entrar}>
        <h1>Sistema Jurídico</h1>
        <p>Faça login para continuar</p>

        <label>E-mail</label>
        <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} required />

        <label>Senha</label>
        <input type="password" value={senha} onChange={(e) => setSenha(e.target.value)} required />

        {erro && <div className="mensagem erro">{erro}</div>}

        <button type="submit">Entrar</button>

        <p className="link-login">
          É advogado e não tem acesso? <Link to="/cadastro">Cadastre-se</Link>
        </p>
      </form>
    </div>
  )
}

export default Login
