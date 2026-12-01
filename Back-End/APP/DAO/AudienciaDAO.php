<?php

namespace APP\DAO;

use APP\models\AudienciaModel;
use PDO;

class AudienciaDAO extends conexao{

    public function __construct(){
        parent::__construct();
    }

    public function listarTodas(): array{
        // junta com o processo e com o cliente do processo
        return $this->pdo->query("select au.*, p.numero_processo, c.nome as cliente_nome
            from audiencias au
            inner join processos p on p.id = au.processo_id
            inner join clientes c on c.id = p.cliente_id
            order by au.data_audiencia, au.hora")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function inserir(AudienciaModel $aud): void{
        $statement = $this->pdo->prepare("insert into audiencias(processo_id, vara, tipo, data_audiencia, hora) values (:processo_id, :vara, :tipo, :data_audiencia, :hora)");
        $statement->execute([
            "processo_id" => $aud->getProcessoId(),
            "vara" => $aud->getVara(),
            "tipo" => $aud->getTipo(),
            "data_audiencia" => $aud->getDataAudiencia(),
            "hora" => $aud->getHora()
        ]);
    }

    public function alterar(AudienciaModel $aud): void{
        $statement = $this->pdo->prepare("update audiencias set processo_id = :processo_id, vara = :vara, tipo = :tipo, data_audiencia = :data_audiencia, hora = :hora where id = :id");
        $statement->execute([
            "processo_id" => $aud->getProcessoId(),
            "vara" => $aud->getVara(),
            "tipo" => $aud->getTipo(),
            "data_audiencia" => $aud->getDataAudiencia(),
            "hora" => $aud->getHora(),
            "id" => $aud->getId()
        ]);
    }

    public function deletar(int $id): void{
        $statement = $this->pdo->prepare("delete from audiencias where id = :id");
        $statement->execute(["id" => $id]);
    }

}

?>
