
pipeline {
    agent any

    options {
        timestamps()
        disableConcurrentBuilds()
    }

    environment {
        BRANCH = 'staging'
        DEPLOY_DIR = '/home/dapiw/docker/laravel-sia-apotek/staging'
        COMPOSE_SERVICE = 'laravel.test'
    }

    stages {
        stage('Checkout') {
            steps {
                git branch: 'staging',
                    credentialsId: 'github-sia-apotek',
                    url: 'git@github.com:fatedavi/sia-apotek.git'
            }
        }

        stage('Deploy to Ubuntu') {
            steps {
                withCredentials([
                    sshUserPrivateKey(
                        credentialsId: 'home-server-ssh',
                        keyFileVariable: 'SSH_KEY',
                        usernameVariable: 'SSH_USER'
                    )
                ]) {
                    sh '''
                        set -eu

                        ssh -i "$SSH_KEY" \
                            -o StrictHostKeyChecking=yes \
                            "$SSH_USER@$DEPLOY_HOST" \
                            "cd '$DEPLOY_DIR' &&
                             git fetch origin staging &&
                             git reset --hard origin/staging &&
                             sudo docker compose exec -T laravel.test php artisan optimize:clear &&
                             sudo docker compose exec -T laravel.test php artisan queue:restart &&
                             sudo docker compose restart laravel.test queue queue-heavy scheduler"
                    '''
                }
            }
        }
    }

    post {
        success {
            echo 'Deployment staging berhasil.'
        }
        failure {
            echo 'Deployment gagal. Periksa Console Output.'
        }
    }
}
