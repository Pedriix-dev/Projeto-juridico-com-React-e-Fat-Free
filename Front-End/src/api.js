// funcao que faz todas as requisicoes para a API
// ela ja coloca o token no cabecalho Authorization

const URL_API = '/api'

export async function api(caminho, metodo = 'GET', corpo = null) {
  const token = localStorage.getItem('token')

  const opcoes = {
    method: metodo,
    headers: {
      'Content-Type': 'application/json',
    },
  }

  if (token) {
    opcoes.headers['Authorization'] = 'Bearer ' + token
  }

  if (corpo) {
    opcoes.body = JSON.stringify(corpo)
  }

  const resposta = await fetch(URL_API + caminho, opcoes)
  const json = await resposta.json()

  // token invalido ou vencido: volta para o login
  if (resposta.status === 401 && caminho !== '/login') {
    localStorage.clear()
    window.location.href = '/login'
  }

  return json
}
