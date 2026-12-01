import { Link } from 'react-router-dom'

function Inicio() {
  const nome = localStorage.getItem('nome')
  const advogado = localStorage.getItem('advogado')
  const oab = localStorage.getItem('oab')

  return (
    <div>
      <h2>Bem-vindo, {nome}!</h2>
      <p>Advogado vinculado ao seu usuário: <b>{advogado}</b> (OAB {oab})</p>

      <div className="cards">
        <Link to="/clientes" className="card">Clientes</Link>
        <Link to="/advogados" className="card">Advogados</Link>
        <Link to="/processos" className="card">Processos</Link>
        <Link to="/audiencias" className="card">Audiências</Link>
      </div>
    </div>
  )
}

export default Inicio
