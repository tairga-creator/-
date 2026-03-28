<?php

declare(strict_types=1);

namespace Orbita\Site\Command\User;

use Orbita\Site\Domain\Dto\User\UserDto;
use Orbita\Site\Domain\Enum\User\UserTypeEnum;
use Orbita\Site\Domain\Service\UserService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Question\Question;
use Throwable;

#[AsCommand(
    name: 'app:user:create-super-admin',
    description: 'create super admin user'
)]
class UserCreateSuperAdminCommand extends Command
{
    public function __construct(
        private readonly UserService $userService
    )
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $helper = $this->getHelper('question');

        $questionEmail = new Question('Enter email: ');
        $email = $helper->ask($input, $output, $questionEmail);

        $questionPhone = new Question('Enter phone: ');
        $phone = $helper->ask($input, $output, $questionPhone);

        $questionPassword = new Question('Enter password: ');
        $password = $helper->ask($input, $output, $questionPassword);

        $questionType = new ChoiceQuestion(
            'Select type: ',
            ['super_admin_all']
        );
        $questionType->setErrorMessage('Type %s is invalid.');
        $type = $helper->ask($input, $output, $questionType);

        try {
            $userDto = new UserDto();
            $userDto->setEmail($email);
            $userDto->setPassword($password);
            $userDto->setPhone($phone);
            $userDto->setType(UserTypeEnum::getFromStringValue($type));
            $this->userService->addSuperAdmin($userDto);

            $output->writeln('create super admin success');
            return Command::SUCCESS;
        } catch (Throwable $e) {
            $output->writeln('create super admin fail');
            $output->writeln($e->getMessage());
            return Command::FAILURE;
        }
    }
}
