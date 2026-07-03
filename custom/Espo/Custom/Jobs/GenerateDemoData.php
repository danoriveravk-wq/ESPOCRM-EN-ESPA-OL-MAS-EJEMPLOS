<?php

namespace Espo\Custom\Jobs;

use Espo\Core\Job\JobDataLess;
use Espo\ORM\EntityManager;

class GenerateDemoData implements JobDataLess
{
    private EntityManager $entityManager;

    public function __construct(EntityManager $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function run(): void
    {
        $GLOBALS['log']->info("GenerateDemoData: Starting HR-focused demo data generation...");

        // 0. Fetch the admin user to assign activities to their calendar
        $adminUser = $this->entityManager->getRepository('User')->where(['userName' => 'admin'])->findOne();
        $adminUserId = $adminUser ? $adminUser->get('id') : null;

        // Cleanup existing data to keep it clean and focused on HR
        $pdo = $this->entityManager->getPDO();
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $tables = [
            'account', 'contact', 'lead', 'opportunity', 
            'contact_opportunity', 'task', 'meeting', 
            'call', 'case', 'knowledge_base_article',
            'meeting_user', 'call_user'
        ];
        foreach ($tables as $table) {
            $pdo->exec("TRUNCATE TABLE `$table`;");
        }
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
        $GLOBALS['log']->info("GenerateDemoData: Cleanup of old tables completed.");

        // 1. Create Departments/Subsidiaries (Accounts)
        $accountsData = [
            ['name' => 'Departamento de Tecnología y Desarrollo', 'industry' => 'Technology', 'website' => 'https://ti.empresa.cl'],
            ['name' => 'División de Operaciones y Logística', 'industry' => 'Transportation', 'website' => 'https://operaciones.empresa.cl'],
            ['name' => 'Área de Marketing y Comunicaciones', 'industry' => 'Communications', 'website' => 'https://marketing.empresa.cl'],
            ['name' => 'Departamento de Finanzas y Administración', 'industry' => 'Finance', 'website' => 'https://finanzas.empresa.cl'],
            ['name' => 'Sucursal Corporativa Santiago Centro', 'industry' => 'Business Services', 'website' => 'https://corporativo.empresa.cl']
        ];

        $createdAccounts = [];
        foreach ($accountsData as $data) {
            $account = $this->entityManager->getNewEntity('Account');
            $account->set('name', $data['name']);
            $account->set('industry', $data['industry']);
            $account->set('website', $data['website']);
            if ($adminUserId) {
                $account->set('assignedUserId', $adminUserId);
            }
            $this->entityManager->saveEntity($account);
            $createdAccounts[] = $account;
            $GLOBALS['log']->info("GenerateDemoData: Created Department '{$data['name']}'");
        }

        // 2. Create Employees / Hiring Managers (Contacts)
        $contactsData = [
            ['firstName' => 'Daniel', 'lastName' => 'Rivera', 'email' => 'daniel.rivera@rrhh.empresa.cl', 'phone' => '+56911112222', 'title' => 'Jefe de Selección de Personal'],
            ['firstName' => 'Andrés', 'lastName' => 'Silva', 'email' => 'andres.silva@ti.empresa.cl', 'phone' => '+56933334444', 'title' => 'Director de Tecnología'],
            ['firstName' => 'Patricia', 'lastName' => 'Rojas', 'email' => 'patricia.rojas@operaciones.empresa.cl', 'phone' => '+56955556666', 'title' => 'Gerente de Operaciones'],
            ['firstName' => 'Carlos', 'lastName' => 'Muñoz', 'email' => 'carlos.munoz@finanzas.empresa.cl', 'phone' => '+56977778888', 'title' => 'Director de Finanzas'],
            ['firstName' => 'María', 'lastName' => 'González', 'email' => 'm.gonzalez@rrhh.empresa.cl', 'phone' => '+56999990000', 'title' => 'Coordinadora de Onboarding']
        ];

        $createdContacts = [];
        foreach ($contactsData as $i => $data) {
            $contact = $this->entityManager->getNewEntity('Contact');
            $contact->set('firstName', $data['firstName']);
            $contact->set('lastName', $data['lastName']);
            $contact->set('emailAddress', $data['email']);
            $contact->set('phoneNumber', $data['phone']);
            $contact->set('title', $data['title']);
            if (isset($createdAccounts[$i])) {
                $contact->set('accountId', $createdAccounts[$i]->get('id'));
            }
            if ($adminUserId) {
                $contact->set('assignedUserId', $adminUserId);
            }
            $this->entityManager->saveEntity($contact);
            $createdContacts[] = $contact;
            $GLOBALS['log']->info("GenerateDemoData: Created Employee '{$data['firstName']} {$data['lastName']}'");
        }

        // 3. Create Applicants / Candidates (Leads / Referencias)
        $leadsData = [
            ['firstName' => 'Javier', 'lastName' => 'Araya', 'status' => 'New', 'source' => 'Web'], // Postulante Desarrollador
            ['firstName' => 'Camila', 'lastName' => 'Contreras', 'status' => 'Assigned', 'source' => 'Email'], // Postulante Analista Cuentas
            ['firstName' => 'Rodrigo', 'lastName' => 'Pérez', 'status' => 'In Process', 'source' => 'Call'], // Postulante Supervisor Bodega
            ['firstName' => 'Valentina', 'lastName' => 'Díaz', 'status' => 'Converted', 'source' => 'Partner'], // Oferta Enviada UX/UI
            ['firstName' => 'Felipe', 'lastName' => 'Espinoza', 'status' => 'Recycled', 'source' => 'Web'] // Candidato Guardado en Carpeta
        ];

        foreach ($leadsData as $data) {
            $lead = $this->entityManager->getNewEntity('Lead');
            $lead->set('firstName', $data['firstName']);
            $lead->set('lastName', $data['lastName']);
            $lead->set('status', $data['status']);
            $lead->set('source', $data['source']);
            if ($adminUserId) {
                $lead->set('assignedUserId', $adminUserId);
            }
            $this->entityManager->saveEntity($lead);
            $GLOBALS['log']->info("GenerateDemoData: Created Candidate Lead '{$data['firstName']} {$data['lastName']}'");
        }

        // 4. Create Recruitment Processes / Job Openings (Opportunities)
        $opportunitiesData = [
            ['name' => 'Búsqueda: Desarrollador Senior Python', 'stage' => 'Qualification', 'amount' => 3500, 'probability' => 20],
            ['name' => 'Búsqueda: Ingeniero DevOps Cloud', 'stage' => 'Proposal', 'amount' => 4200, 'probability' => 50],
            ['name' => 'Búsqueda: Analista Contable Junior', 'stage' => 'Negotiation', 'amount' => 1200, 'probability' => 80],
            ['name' => 'Búsqueda: Subgerente de Operaciones', 'stage' => 'Closed Won', 'amount' => 5000, 'probability' => 100],
            ['name' => 'Búsqueda: Diseñador UI Temporal', 'stage' => 'Closed Lost', 'amount' => 1800, 'probability' => 0]
        ];

        foreach ($opportunitiesData as $i => $data) {
            $opp = $this->entityManager->getNewEntity('Opportunity');
            $opp->set('name', $data['name']);
            $opp->set('stage', $data['stage']);
            $opp->set('amount', $data['amount']);
            $opp->set('probability', $data['probability']);
            if (isset($createdAccounts[$i])) {
                $opp->set('accountId', $createdAccounts[$i]->get('id'));
            }
            if ($adminUserId) {
                $opp->set('assignedUserId', $adminUserId);
            }
            $this->entityManager->saveEntity($opp);

            // Link to the candidate
            if (isset($createdContacts[$i])) {
                try {
                    $this->entityManager->getRepository('Opportunity')
                        ->getRelation($opp, 'contacts')
                        ->relate($createdContacts[$i]);
                } catch (\Exception $e) {
                    $GLOBALS['log']->error("GenerateDemoData: Error linking Contact to recruitment process: " . $e->getMessage());
                }
            }

            $GLOBALS['log']->info("GenerateDemoData: Created Recruitment Process '{$data['name']}'");
        }

        // 5. Create HR Tasks
        $tasksData = [
            ['name' => 'Revisar portafolio técnico de Valentina Díaz (UX)', 'status' => 'In Progress', 'daysOffset' => 2],
            ['name' => 'Enviar contrato firmado a Subgerente de Operaciones', 'status' => 'Completed', 'daysOffset' => -1],
            ['name' => 'Coordinar examen psicolaboral para Rodrigo Pérez', 'status' => 'Not Started', 'daysOffset' => 4]
        ];

        foreach ($tasksData as $i => $data) {
            $task = $this->entityManager->getNewEntity('Task');
            $task->set('name', $data['name']);
            $task->set('status', $data['status']);
            $dueDate = (new \DateTime())->modify("+{$data['daysOffset']} days")->format('Y-m-d H:i:s');
            $task->set('dateDue', $dueDate);
            if (isset($createdAccounts[$i])) {
                $task->set('parentId', $createdAccounts[$i]->get('id'));
                $task->set('parentType', 'Account');
            }
            if ($adminUserId) {
                $task->set('assignedUserId', $adminUserId);
            }
            $this->entityManager->saveEntity($task);
            $GLOBALS['log']->info("GenerateDemoData: Created HR Task '{$data['name']}'");
        }

        // 6. Create Job Interviews (Meetings)
        $meetingsData = [
            ['name' => 'Entrevista técnica: Javier Araya (Python)', 'status' => 'Held', 'offset' => 0, 'hour' => '10:00', 'duration' => 3600], // Today 10:00
            ['name' => 'Entrevista psicolaboral: Camila Contreras', 'status' => 'Planned', 'offset' => 1, 'hour' => '14:30', 'duration' => 1800], // Tomorrow 14:30
            ['name' => 'Reunión: Definición de perfil DevOps con Andrés Silva', 'status' => 'Planned', 'offset' => 2, 'hour' => '11:00', 'duration' => 2700] // Day after tomorrow 11:00
        ];

        foreach ($meetingsData as $i => $data) {
            $meeting = $this->entityManager->getNewEntity('Meeting');
            $meeting->set('name', $data['name']);
            $meeting->set('status', $data['status']);
            
            $start = (new \DateTime())->modify("+{$data['offset']} days");
            $timeParts = explode(':', $data['hour']);
            $start->setTime((int)$timeParts[0], (int)$timeParts[1], 0);
            
            $end = clone $start;
            $end->modify("+{$data['duration']} seconds");
            
            // Format to UTC for DB (EspoCRM handles timezone conversion)
            $meeting->set('dateStart', $start->format('Y-m-d H:i:s'));
            $meeting->set('dateEnd', $end->format('Y-m-d H:i:s'));
            
            if (isset($createdAccounts[$i])) {
                $meeting->set('parentId', $createdAccounts[$i]->get('id'));
                $meeting->set('parentType', 'Account');
            }
            if ($adminUserId) {
                $meeting->set('assignedUserId', $adminUserId);
            }
            $this->entityManager->saveEntity($meeting);

            // Add admin user as attendee to show in the calendar
            if ($adminUser) {
                try {
                    $this->entityManager->getRepository('Meeting')
                        ->getRelation($meeting, 'users')
                        ->relate($adminUser);
                } catch (\Exception $e) {
                    $GLOBALS['log']->error("GenerateDemoData: Error adding attendee to meeting: " . $e->getMessage());
                }
            }

            $GLOBALS['log']->info("GenerateDemoData: Created Interview Meeting '{$data['name']}'");
        }

        // 7. Create Screening Calls (Calls)
        $callsData = [
            ['name' => 'Filtro telefónico inicial: Rodrigo Pérez', 'status' => 'Held', 'offset' => 0, 'hour' => '09:00', 'duration' => 600], // Today 09:00
            ['name' => 'Llamada de oferta salarial: Valentina Díaz', 'status' => 'Planned', 'offset' => 1, 'hour' => '16:00', 'duration' => 900], // Tomorrow 16:00
            ['name' => 'Contacto inicial descartado: Felipe Espinoza', 'status' => 'Not Held', 'offset' => -1, 'hour' => '11:00', 'duration' => 0]
        ];

        foreach ($callsData as $i => $data) {
            $call = $this->entityManager->getNewEntity('Call');
            $call->set('name', $data['name']);
            $call->set('status', $data['status']);
            
            $start = (new \DateTime())->modify("+{$data['offset']} days");
            $timeParts = explode(':', $data['hour']);
            $start->setTime((int)$timeParts[0], (int)$timeParts[1], 0);
            
            $call->set('dateStart', $start->format('Y-m-d H:i:s'));
            $call->set('duration', $data['duration']);
            
            if (isset($createdAccounts[$i])) {
                $call->set('parentId', $createdAccounts[$i]->get('id'));
                $call->set('parentType', 'Account');
            }
            if ($adminUserId) {
                $call->set('assignedUserId', $adminUserId);
            }
            $this->entityManager->saveEntity($call);

            // Add admin user as attendee to show in the calendar
            if ($adminUser) {
                try {
                    $this->entityManager->getRepository('Call')
                        ->getRelation($call, 'users')
                        ->relate($adminUser);
                } catch (\Exception $e) {
                    $GLOBALS['log']->error("GenerateDemoData: Error adding attendee to call: " . $e->getMessage());
                }
            }

            $GLOBALS['log']->info("GenerateDemoData: Created Screening Call '{$data['name']}'");
        }

        // 8. Create Employee Tickets/Inquiries (Cases)
        $casesData = [
            ['name' => 'Error en liquidación de sueldo de junio - Juan Pérez', 'status' => 'New', 'priority' => 'High'],
            ['name' => 'Solicitud de credencial de acceso - Nueva Contratación', 'status' => 'Assigned', 'priority' => 'Normal'],
            ['name' => 'Actualización de cargas familiares en caja de compensación', 'status' => 'Closed', 'priority' => 'Low']
        ];

        foreach ($casesData as $i => $data) {
            $case = $this->entityManager->getNewEntity('Case');
            $case->set('name', $data['name']);
            $case->set('status', $data['status']);
            $case->set('priority', $data['priority']);
            if (isset($createdAccounts[$i])) {
                $case->set('accountId', $createdAccounts[$i]->get('id'));
            }
            if ($adminUserId) {
                $case->set('assignedUserId', $adminUserId);
            }
            $this->entityManager->saveEntity($case);
            $GLOBALS['log']->info("GenerateDemoData: Created HR Case '{$data['name']}'");
        }

        // 9. Create HR Policies & Guides (Knowledge Base)
        $kbArticles = [
            ['name' => 'Manual de Onboarding y Bienvenida para Nuevos Talentos', 'status' => 'Published', 'text' => '<p>Bienvenido a nuestra empresa. Este documento detalla tus primeros pasos, entrega de equipamiento y accesos a nuestras plataformas corporativas.</p>'],
            ['name' => 'Política interna de Trabajo Híbrido y Flexibilidad Horaria', 'status' => 'Published', 'text' => '<p>Detalles sobre la modalidad de trabajo híbrido (3 días remoto, 2 presencial), registro de asistencia y cobertura de gastos de conectividad.</p>'],
            ['name' => 'Guía rápida para la rendición de gastos corporativos', 'status' => 'Draft', 'text' => '<p>Borrador del proceso de carga de boletas y rendiciones mensuales para gastos de traslados, alimentación o viáticos.</p>']
        ];

        foreach ($kbArticles as $data) {
            $article = $this->entityManager->getNewEntity('KnowledgeBaseArticle');
            $article->set('name', $data['name']);
            $article->set('status', $data['status']);
            $article->set('text', $data['text']);
            $this->entityManager->saveEntity($article);
            $GLOBALS['log']->info("GenerateDemoData: Created HR KB Article '{$data['name']}'");
        }

        $GLOBALS['log']->info("GenerateDemoData: HR-focused demo data generation completed successfully!");
    }
}
