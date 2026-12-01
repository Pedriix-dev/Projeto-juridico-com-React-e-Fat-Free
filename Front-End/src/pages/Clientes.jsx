import { useEffect, useState } from 'react'
import { api } from '../api'

const vazio = { nome: '', email: '', telefone: '' }

function Clientes() {
  const [clientes, setClientes] = useState([])
  const [form, setForm] = useState(vazio)
  const [editandoId, setEditandoId] = useState(null)
  const [mensagem, setMensagem] = useState(null)

  async function carregar() {
    const resposta = await api('/clientes')
    setClientes(resposta.data || [])
  }

  useEffect(() => {
    carregar()
  }, [])

  function mudarCampo(e) {
    setForm({ ...form, [e.target.name]: e.target.value })
  }

  async function salvar(e) {
    e.preventDefault()

    let resposta
    if (editandoId) {
      resposta = await api('/clientes/' + editandoId, 'PUT', form)
    } else {
      resposta = await api('/clientes', 'POST', form)
    }

    setMensagem(resposta)
    if (resposta.status === 200) {
      cancelar()
      carregar()
    }
  }

  function editar(cliente) {
    setEditandoId(cliente.id)
    setForm({ nome: cliente.nome, email: cliente.email || '', telefone: cliente.telefone || '' })
  }

  function cancelar() {
    setEditandoId(null)
    setForm(vazio)
  }

  async function excluir(id) {
    if (!window.confirm('Deseja excluir este cliente?')) return
    const resposta = await api('/clientes/' + id, 'DELETE')
    setMensagem(resposta)
    carregar()
  }

  return (
    <div>
      <h2>Clientes</h2>

      <form className="formulario" onSubmit={salvar}>
        <h3>{editandoId ? 'Editar cliente' : 'Novo cliente'}</h3>
        <input name="nome" placeholder="Nome" value={form.nome} onChange={mudarCampo} required />
        <input name="email" placeholder="E-mail" value={form.email} onChange={mudarCampo} />
        <input name="telefone" placeholder="Telefone" value={form.telefone} onChange={mudarCampo} />
        <div className="botoes">
          <button type="submit">{editandoId ? 'Salvar alteração' : 'Cadastrar'}</button>
          {editandoId && <button type="button" className="btn-cinza" onClick={cancelar}>Cancelar</button>}
        </div>
      </form>

      {mensagem && (
        <div className={'mensagem ' + (mensagem.status === 200 ? 'sucesso' : 'erro')}>{mensagem.message}</div>
      )}

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          {clientes.map((c) => (
            <tr key={c.id}>
              <td>{c.id}</td>
              <td>{c.nome}</td>
              <td>{c.email}</td>
              <td>{c.telefone}</td>
              <td>
                <button className="btn-pequeno" onClick={() => editar(c)}>Editar</button>
                <button className="btn-pequeno btn-vermelho" onClick={() => excluir(c.id)}>Excluir</button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  )
}

export default Clientes
