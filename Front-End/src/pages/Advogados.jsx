import { useEffect, useState } from 'react'
import { api } from '../api'

const vazio = { nome: '', oab: '', email: '' }

function Advogados() {
  const [advogados, setAdvogados] = useState([])
  const [form, setForm] = useState(vazio)
  const [editandoId, setEditandoId] = useState(null)
  const [mensagem, setMensagem] = useState(null)

  async function carregar() {
    const resposta = await api('/advogados')
    setAdvogados(resposta.data || [])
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
      resposta = await api('/advogados/' + editandoId, 'PUT', form)
    } else {
      resposta = await api('/advogados', 'POST', form)
    }

    setMensagem(resposta)
    if (resposta.status === 200) {
      cancelar()
      carregar()
    }
  }

  function editar(advogado) {
    setEditandoId(advogado.id)
    setForm({ nome: advogado.nome, oab: advogado.oab, email: advogado.email || '' })
  }

  function cancelar() {
    setEditandoId(null)
    setForm(vazio)
  }

  async function excluir(id) {
    if (!window.confirm('Deseja excluir este advogado?')) return
    const resposta = await api('/advogados/' + id, 'DELETE')
    setMensagem(resposta)
    carregar()
  }

  return (
    <div>
      <h2>Advogados</h2>

      <form className="formulario" onSubmit={salvar}>
        <h3>{editandoId ? 'Editar advogado' : 'Novo advogado'}</h3>
        <input name="nome" placeholder="Nome" value={form.nome} onChange={mudarCampo} required />
        <input name="email" placeholder="E-mail" value={form.email} onChange={mudarCampo} />
        <input name="oab" placeholder="OAB (ex: SP 123456)" value={form.oab} onChange={mudarCampo} required />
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
            <th>OAB</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          {advogados.map((c) => (
            <tr key={c.id}>
              <td>{c.id}</td>
              <td>{c.nome}</td>
              <td>{c.email}</td>
              <td>{c.oab}</td>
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

export default Advogados
