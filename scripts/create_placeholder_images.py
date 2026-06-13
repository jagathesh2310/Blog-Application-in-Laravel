import os
import base64

placeholder = base64.b64decode(
    'iVBORw0KGgoAAAANSUhEUgAAAEAAAABACAYAAACqaXHeAAABpUlEQVR4nO2YPU7DUBCFZ7gAysLBBW6Bv0CUYFGngD+gHPoFYUHEVj0A7fQlB4BGb0FFq0FJAElbCvqT2tL9v7Z1s7M7M7N7s1uZma3F3lJJkQq53gT+f8/5MpFnU0gFhNCIYgAg3BGQi6GYB0k7wGBMQqDngIoQwABuC4VhQ8oYewcyALhP6QkQ6F4D3IDSNP9KdM3eI1L9tUKj3B6zNqMjx3W1nReQAUUJeQePptw+h0RiW7/TaImAO08geYNAB0b8IhEOzLMgBpA0Sx0hTj6r3kHcBHBhzNSQIPBthhFaG1U6P2UASD2xv1IfMPOs4ePv9z6Qqu8euY0w0vPiVgANcDPANKF21P/wH4Cw1beYCoAU4BlBqkgZoc2wJoIRkmLSAn4jL7BfQ0I0y2o3gGQAYgtBvma+7qSbqCy9YNwaGI78QmA5JYCqA9ZkFah+01Y8GieuQXyDhPAngM2ACX4N7QFPOPpI6DcRpW6HcPqS2dAUwA4Ql0eQ4uF1r04IbkGmTyTwF8D7pJUNd8D6FiYw6r5rL0s2WvAjeAb1WG0R4Fr0F8Q2ss+VnOjJgF2B82w2u3gkgG0wAAAABJRU5ErkJggg=='
)
paths = [
    'storage/app/public/articles/images/no-image',
    'storage/app/public/categories/images/no-image'
]
for path in paths:
    os.makedirs(path, exist_ok=True)
    file_path = os.path.join(path, 'img.png')
    with open(file_path, 'wb') as f:
        f.write(placeholder)
    print(f'Created {file_path}')
