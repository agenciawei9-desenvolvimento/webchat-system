<?php

namespace Database\Seeders;

use App\Models\FlowOption;
use App\Models\FlowStep;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@local.test'],
            ['name' => 'Administrador', 'password' => Hash::make('admin123'), 'role' => 'admin', 'is_active' => true]
        );
        User::firstOrCreate(
            ['email' => 'atendente@local.test'],
            ['name' => 'Atendente', 'password' => Hash::make('atendente123'), 'role' => 'attendant', 'is_active' => true]
        );

        $w = Workspace::firstOrCreate(
            ['slug' => '0dcb5594'],
            [
                'name' => 'Agência Wei9',
                'welcome_message' => 'Olá! Somos a Agência Wei9. Como podemos ajudar você hoje?',
                'auto_start_message' => 'Olá, {nome}! Recebemos seu contato pelo WhatsApp. Escolha uma opção abaixo para continuar.',
                'primary_color' => '#0f4c81',
                'is_active' => true,
            ]
        );

        if ($w->flowSteps()->count() === 0) {
            $menu = FlowStep::create(['workspace_id'=>$w->id,'title'=>'Menu inicial','is_start'=>true,'is_handover'=>false,'sort_order'=>1,
                'message'=>"Olá, {nome}! 👋\nSou o atendimento automático da {empresa}.\n\nEscolha uma opção para continuar:"]);
            $sobre = FlowStep::create(['workspace_id'=>$w->id,'title'=>'Sobre serviços','is_start'=>false,'is_handover'=>false,'sort_order'=>2,
                'message'=>"Atuamos com marketing digital, sites e automações.\n\nO que você deseja saber?"]);
            $horario = FlowStep::create(['workspace_id'=>$w->id,'title'=>'Horário','is_start'=>false,'is_handover'=>false,'sort_order'=>3,
                'message'=>"Nosso atendimento humano funciona de Seg a Sex, 08:00 às 18:00.\n\nPosso ajudar com mais algo?"]);
            $humano = FlowStep::create(['workspace_id'=>$w->id,'title'=>'Falar com atendente','is_start'=>false,'is_handover'=>true,'sort_order'=>4,
                'message'=>"Certo, {nome}. Você será atendido por um de nossos atendentes.\n\nDigite sua mensagem abaixo que responderemos por aqui."]);
            $fim = FlowStep::create(['workspace_id'=>$w->id,'title'=>'Finalizado','is_start'=>false,'is_handover'=>false,'sort_order'=>5,
                'message'=>"Obrigado pelo contato, {nome}! ✅\nSe precisar, é só abrir o link novamente."]);

            FlowOption::create(['flow_step_id'=>$menu->id,'label'=>'Conhecer serviços','next_step_id'=>$sobre->id,'sort_order'=>1,'result_message'=>'Perfeito, vou te mostrar nossas opções.']);
            FlowOption::create(['flow_step_id'=>$menu->id,'label'=>'Horário de atendimento','next_step_id'=>$horario->id,'sort_order'=>2,'result_message'=>null]);
            FlowOption::create(['flow_step_id'=>$menu->id,'label'=>'Falar com atendente','next_step_id'=>$humano->id,'sort_order'=>3,'result_message'=>'Vou te direcionar para um atendente.']);

            FlowOption::create(['flow_step_id'=>$sobre->id,'label'=>'Quero um orçamento','next_step_id'=>$humano->id,'sort_order'=>1,'result_message'=>'Ótimo! Vamos encaminhar para orçamento.']);
            FlowOption::create(['flow_step_id'=>$sobre->id,'label'=>'Voltar ao menu','next_step_id'=>$menu->id,'sort_order'=>2,'result_message'=>null]);

            FlowOption::create(['flow_step_id'=>$horario->id,'label'=>'Voltar ao menu','next_step_id'=>$menu->id,'sort_order'=>1,'result_message'=>null]);
            FlowOption::create(['flow_step_id'=>$horario->id,'label'=>'Encerrar','next_step_id'=>$fim->id,'sort_order'=>2,'result_message'=>null]);

            FlowOption::create(['flow_step_id'=>$fim->id,'label'=>'Voltar ao início','next_step_id'=>$menu->id,'sort_order'=>1,'result_message'=>null]);
        } else {
            // ensure handover flag on existing "humano" step
            FlowStep::where('workspace_id',$w->id)->where('title','Falar com atendente')->update(['is_handover'=>true]);
        }
    }
}
