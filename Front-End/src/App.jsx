import { Routes, Route, Navigate } from 'react-router-dom'
import Menu from './components/Menu'
import Login from './pages/Login'
import Cadastro from './pages/Cadastro'
import Inicio from './pages/Inicio'
import Clientes from './pages/Clientes'
import Advogados from './pages/Advogados'
import Processos from './pages/Processos'
import Audiencias from './pages/Audiencias'
import QuemSomos from './pages/QuemSomos'

// so deixa entrar na pagina se tiver token salvo
function RotaProtegida({ children }) {
  const token = localStorage.getItem('token')

  if (!token) {
    return <Navigate to="/login" />
  }

  return (
    <>
      <Menu />
      <div className="conteudo">{children}</div>
    </>
  )
}

function App() {
  return (
    <Routes>
      <Route path="/login" element={<Login />} />
      <Route path="/cadastro" element={<Cadastro />} />
      <Route path="/" element={<RotaProtegida><Inicio /></RotaProtegida>} />
      <Route path="/clientes" element={<RotaProtegida><Clientes /></RotaProtegida>} />
      <Route path="/advogados" element={<RotaProtegida><Advogados /></RotaProtegida>} />
      <Route path="/processos" element={<RotaProtegida><Processos /></RotaProtegida>} />
      <Route path="/audiencias" element={<RotaProtegida><Audiencias /></RotaProtegida>} />
      <Route path="/quem-somos" element={<RotaProtegida><QuemSomos /></RotaProtegida>} />
      <Route path="*" element={<Navigate to="/" />} />
    </Routes>
  )
}

export default App
