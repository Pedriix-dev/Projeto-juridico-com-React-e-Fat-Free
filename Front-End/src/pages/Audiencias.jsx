import { useEffect, useState } from 'react'
import { api } from '../api'

const vazio = { processo_id: '', vara: '', tipo: 'Conciliação', data_audiencia: '', hora: '' }

// muda a data de 2026-11-20 para 20/11/2026
function formatarData(data) {
  const partes = data.split('-')
  return partes[2] + '/' + partes[1] + '/' + partes[0]
}

function Audiencias() {
  const [audiencias, setAudiencias] = useState([])
  const [processos, setProcessos] = useState([])
  const [form, setForm] = useState(vazio)
  const [editandoId, setEditandoId] = useState(null)
  const [mensagem, setMensagem] = useState(null)

  async function carregar() {
    const resposta = await api('/audiencias')
    setAudiencias(resposta.data || [])
  }

  async function carregarProcessos() {
    const resposta = await api('/processos')
    setProcessos(resposta.data || [])
  }

  useEffect(() => {
    carregar()
    carregarProcessos()
  }, [])

  function mudarCampo(e) {
    setForm({ ...form, [e.target.name]: e.target.value })
  }

  async function salvar(e) {
    e.preventDefault()

    let resposta
    if (editandoId) {
      resposta = await api('/audiencias/' + editandoId, 'PUT', form)
    } else {
      resposta = await api('/audiencias', 'POST', form)
    }

    setMensagem(resposta)
    if (resposta.status === 200) {
      cancelar()
      carregar()
    }
  }

  function editar(a) {
    setEditandoId(a.id)
    setForm({
      processo_id: a.processo_id,
      vara: a.vara,
      tipo: a.tipo,
      data_audiencia: a.data_audiencia,
      hora: a.hora.substring(0, 5),
    })
  }

  function cancelar() {
    setEditandoId(null)
    setForm(vazio)
  }

  async function excluir(id) {
    if (!window.confirm('Deseja excluir esta audiência?')) return
    const resposta = await api('/audiencias/' + id, 'DELETE')
    setMensagem(resposta)
    carregar()
  }

  return (
    <div>
      <h2>Audiências</h2>

      <form className="formulario" onSubmit={salvar}>
        <h3>{editandoId ? 'Editar audiência' : 'Nova audiência'}</h3>

        <select name="processo_id" value={form.processo_id} onChange={mudarCampo} required>
          <option value="">Selecione o processo</option>
          {processos.map((p) => (
            <option key={p.id} value={p.id}>{p.numero_processo} - {p.cliente_nome}</option>
          ))}
        </select>

        <input name="vara" placeholder="Vara (ex: 1ª Vara Cível de Araçatuba)" value={form.vara} onChange={mudarCampo} required />

        <select name="tipo" value={form.tipo} onChange={mudarCampo}>
          <option>Conciliação</option>
          <option>Instrução e Julgamento</option>
          <option>Una</option>
        </select>

        <input type="date" name="data_audiencia" value={form.data_audiencia} onChange={mudarCampo} required />
        <input type="time" name="hora" value={form.hora} onChange={mudarCampo} required />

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
            <th>Processo</th>
            <th>Cliente</th>
            <th>Vara</th>
            <th>Tipo</th>
            <th>Data</th>
            <th>Hora</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          {audiencias.map((a) => (
            <tr key={a.id}>
              <td>{a.id}</td>
              <td>{a.numero_processo}</td>
              <td>{a.cliente_nome}</td>
              <td>{a.vara}</td>
              <td>{a.tipo}</td>
              <td>{formatarData(a.data_audiencia)}</td>
              <td>{a.hora.substring(0, 5)}</td>
              <td>
                <button className="btn-pequeno" onClick={() => editar(a)}>Editar</button>
                <button className="btn-pequeno btn-vermelho" onClick={() => excluir(a.id)}>Excluir</button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  )
}

export default Audiencias
