import { NavLink, useNavigate } from 'react-router-dom'
import { api } from '../api'

function Menu() {
  const navigate = useNavigate()
  const nome = localStorage.getItem('nome')

  async function sair() {
    await api('/logout', 'POST')
    localStorage.clear()
    navigate('/login')
  }

  return (
    <nav className="menu">
      <span className="logo">Sistema Jurídico</span>
      <NavLink to="/" end>Início</NavLink>
      <NavLink to="/clientes">Clientes</NavLink>
      <NavLink to="/advogados">Advogados</NavLink>
      <NavLink to="/processos">Processos</NavLink>
      <NavLink to="/audiencias">Audiências</NavLink>
      <NavLink to="/quem-somos">Quem Somos</NavLink>
      <span className="usuario">{nome}</span>
      <button className="btn-sair" onClick={sair}>Sair</button>
    </nav>
  )
}

export default Menu
