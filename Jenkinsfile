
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

                        echo "Starting deployment to Ubuntu..."

                        ssh -i "$SSH_KEY" \
                            -o BatchMode=yes \
                            -o StrictHostKeyChecking=yes \
                            "$SSH_USER@$DEPLOY_HOST" \
                            "cd '$DEPLOY_DIR' &&
                             git fetch origin staging &&
                             git reset --hard origin/staging &&
                             sudo docker compose exec -T laravel.test php artisan optimize:clear &&
                             sudo docker compose exec -T laravel.test php artisan queue:restart &&
                             sudo docker compose restart laravel.test queue queue-heavy scheduler"

                        echo "Deployment completed successfully."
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

        always {
            echo 'Pipeline execution finished.'
        }
    }
}
