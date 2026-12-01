import { useEffect, useState } from 'react'
import { api } from '../api'

const vazio = { numero_processo: '', cliente_id: '', descricao: '', status: 'Em andamento', advogados: [] }

function Processos() {
  const [processos, setProcessos] = useState([])
  const [clientes, setClientes] = useState([])
  const [advogados, setAdvogados] = useState([])
  const [form, setForm] = useState(vazio)
  const [editandoId, setEditandoId] = useState(null)
  const [mensagem, setMensagem] = useState(null)

  async function carregar() {
    const resposta = await api('/processos')
    setProcessos(resposta.data || [])
  }

  // clientes e advogados para preencher o formulario
  async function carregarListas() {
    const respClientes = await api('/clientes')
    const respAdvogados = await api('/advogados')
    setClientes(respClientes.data || [])
    setAdvogados(respAdvogados.data || [])
  }

  useEffect(() => {
    carregar()
    carregarListas()
  }, [])

  function mudarCampo(e) {
    setForm({ ...form, [e.target.name]: e.target.value })
  }

  // marca ou desmarca um advogado (muitos para muitos)
  function marcarAdvogado(id) {
    if (form.advogados.includes(id)) {
      setForm({ ...form, advogados: form.advogados.filter((a) => a !== id) })
    } else {
      setForm({ ...form, advogados: [...form.advogados, id] })
    }
  }

  async function salvar(e) {
    e.preventDefault()

    let resposta
    if (editandoId) {
      resposta = await api('/processos/' + editandoId, 'PUT', form)
    } else {
      resposta = await api('/processos', 'POST', form)
    }

    setMensagem(resposta)
    if (resposta.status === 200) {
      cancelar()
      carregar()
    }
  }

  function editar(p) {
    setEditandoId(p.id)
    setForm({
      numero_processo: p.numero_processo,
      cliente_id: p.cliente_id,
      descricao: p.descricao || '',
      status: p.status,
      advogados: p.advogados.map((a) => a.id),
    })
  }

  function cancelar() {
    setEditandoId(null)
    setForm(vazio)
  }

  async function excluir(id) {
    if (!window.confirm('Deseja excluir este processo? As audiências dele também serão excluídas.')) return
    const resposta = await api('/processos/' + id, 'DELETE')
    setMensagem(resposta)
    carregar()
  }

  return (
    <div>
      <h2>Processos</h2>

      <form className="formulario" onSubmit={salvar}>
        <h3>{editandoId ? 'Editar processo' : 'Novo processo'}</h3>
        <input name="numero_processo" placeholder="Número do processo" value={form.numero_processo} onChange={mudarCampo} required />

        <select name="cliente_id" value={form.cliente_id} onChange={mudarCampo} required>
          <option value="">Selecione o cliente</option>
          {clientes.map((c) => (
            <option key={c.id} value={c.id}>{c.nome}</option>
          ))}
        </select>

        <select name="status" value={form.status} onChange={mudarCampo}>
          <option>Em andamento</option>
          <option>Suspenso</option>
          <option>Arquivado</option>
          <option>Encerrado</option>
        </select>

        <textarea name="descricao" placeholder="Descrição" value={form.descricao} onChange={mudarCampo} />

        <div className="checkboxes">
          <b>Advogados do processo:</b>
          {advogados.map((a) => (
            <label key={a.id}>
              <input type="checkbox" checked={form.advogados.includes(a.id)} onChange={() => marcarAdvogado(a.id)} />
              {a.nome}
            </label>
          ))}
        </div>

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
            <th>Número</th>
            <th>Cliente</th>
            <th>Advogados</th>
            <th>Status</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          {processos.map((p) => (
            <tr key={p.id}>
              <td>{p.id}</td>
              <td>{p.numero_processo}</td>
              <td>{p.cliente_nome}</td>
              <td>{p.advogados.map((a) => a.nome).join(', ')}</td>
              <td>{p.status}</td>
              <td>
                <button className="btn-pequeno" onClick={() => editar(p)}>Editar</button>
                <button className="btn-pequeno btn-vermelho" onClick={() => excluir(p.id)}>Excluir</button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  )
}

export default Processos
