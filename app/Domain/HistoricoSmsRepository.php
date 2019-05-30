<?php


namespace App\Domain;


use Illuminate\Support\Facades\DB;

/**
 * Class HistoricoSmsRepository
 * @package Domain
 */
class HistoricoSmsRepository
{
    /**
     * @return int|null
     */
    public function getIdUltimaCampanha(): ?int
    {
        return DB::table('tb_historico_sms')
            ->select(DB::raw('MAX(id_campanha) as id_campanha'))
            ->first()
            ->id_campanha;
    }

    /**
     * @param string $strIdHistoricoSms
     * @return HistoricoSmsEntity|null
     */
    public function findByIdHistoricoSmsLike(string $strIdHistoricoSms): ?HistoricoSmsEntity
    {
        return HistoricoSmsEntity::where('id_historico_sms', 'ilike', '%' . $strIdHistoricoSms . '%')->first();
    }
}
