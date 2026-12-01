<?php

namespace APP\DAO;

use APP\models\ProcessoModel;
use PDO;

class ProcessoDAO extends conexao{

    public function __construct(){
        parent::__construct();
    }

    public function listarTodos(): array{
        // junta com o cliente (um para muitos)
        $processos = $this->pdo->query("select p.*, c.nome as cliente_nome
            from processos p
            inner join clientes c on c.id = p.cliente_id
            order by p.numero_processo")->fetchAll(PDO::FETCH_ASSOC);

        // para cada processo, busca os advogados dele (muitos para muitos)
        $statement = $this->pdo->prepare("select a.id, a.nome
            from processo_advogado pa
            inner join advogados a on a.id = pa.advogado_id
            where pa.processo_id = :id
            order by a.nome");

        for ($i = 0; $i < count($processos); $i++) {
            $statement->execute(["id" => $processos[$i]['id']]);
            $processos[$i]['advogados'] = $statement->fetchAll(PDO::FETCH_ASSOC);
        }

        return $processos;
    }

    public function inserir(ProcessoModel $proc): void{
        $statement = $this->pdo->prepare("insert into processos(numero_processo, cliente_id, descricao, status) values (:numero_processo, :cliente_id, :descricao, :status)");
        $statement->execute([
            "numero_processo" => $proc->getNumeroProcesso(),
            "cliente_id" => $proc->getClienteId(),
            "descricao" => $proc->getDescricao(),
            "status" => $proc->getStatus()
        ]);

        $id = $this->pdo->lastInsertId();
        $this->salvarAdvogados($id, $proc->getAdvogados());
    }

    public function alterar(ProcessoModel $proc): void{
        $statement = $this->pdo->prepare("update processos set numero_processo = :numero_processo, cliente_id = :cliente_id, descricao = :descricao, status = :status where id = :id");
        $statement->execute([
            "numero_processo" => $proc->getNumeroProcesso(),
            "cliente_id" => $proc->getClienteId(),
            "descricao" => $proc->getDescricao(),
            "status" => $proc->getStatus(),
            "id" => $proc->getId()
        ]);

        $this->salvarAdvogados($proc->getId(), $proc->getAdvogados());
    }

    public function deletar(int $id): void{
        // processo_advogado e audiencias sao apagados juntos (ON DELETE CASCADE)
        $statement = $this->pdo->prepare("delete from processos where id = :id");
        $statement->execute(["id" => $id]);
    }

    // apaga os advogados antigos do processo e grava os novos
    private function salvarAdvogados($processoId, $advogados): void{
        $statement = $this->pdo->prepare("delete from processo_advogado where processo_id = :id");
        $statement->execute(["id" => $processoId]);

        $statement = $this->pdo->prepare("insert into processo_advogado(processo_id, advogado_id) values (:processo_id, :advogado_id)");
        foreach ($advogados as $advogadoId) {
            $statement->execute([
                "processo_id" => $processoId,
                "advogado_id" => $advogadoId
            ]);
        }
    }

}

?>
